<?php

namespace App\Modules\PKM\Services;

use App\Enums\ReviewDecision;
use App\Enums\UserRole;
use App\Models\User;
use App\Modules\PKM\Enums\PkmStatus;
use App\Modules\PKM\Models\PkmReview;
use App\Modules\PKM\Models\PkmReviewerAssignment;
use App\Modules\PKM\Models\PkmRubricCriterion;
use App\Modules\PKM\Models\PkmSubmission;
use App\Support\ActivityLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PkmReviewService
{
    public function __construct(private ActivityLogger $logger) {}

    public function createCriterion(PkmSubmission $submission, User $admin, array $data): PkmRubricCriterion
    {
        $this->assertSubmissionStatus($submission, PkmStatus::InternalSelection);
        if ($submission->reviewerAssignments()->exists()) {
            throw ValidationException::withMessages(['rubric' => 'Rubrik sudah digunakan dalam penugasan reviewer dan tidak dapat diubah.']);
        }

        $criterion = PkmRubricCriterion::create($data + [
            'period_id' => $submission->team->period_id,
            'is_active' => true,
        ]);
        $this->logger->log($admin, 'pkm.rubric.created', "Menambahkan kriteria rubrik {$criterion->code}.", $criterion);

        return $criterion;
    }

    public function assign(PkmSubmission $submission, User $admin, User $reviewer): PkmReviewerAssignment
    {
        $this->assertSubmissionStatus($submission, PkmStatus::InternalSelection);

        if ($reviewer->role !== UserRole::Dosen || ! $reviewer->is_active) {
            throw ValidationException::withMessages(['reviewer_id' => 'Reviewer harus merupakan dosen aktif.']);
        }
        if ($submission->team->isSupervisedBy($reviewer)) {
            throw ValidationException::withMessages(['reviewer_id' => 'Dosen pembimbing tidak dapat menjadi reviewer proposal tim ini.']);
        }
        if (! PkmRubricCriterion::query()->where('period_id', $submission->team->period_id)->where('is_active', true)->exists()) {
            throw ValidationException::withMessages(['rubric' => 'Tambahkan minimal satu kriteria rubrik untuk periode ini sebelum menugaskan reviewer.']);
        }
        if ($submission->reviewerAssignments()->where('reviewer_id', $reviewer->id)->exists()) {
            throw ValidationException::withMessages(['reviewer_id' => 'Reviewer tersebut sudah pernah ditugaskan untuk proposal ini. Pilih reviewer lain.']);
        }

        $assignment = $submission->reviewerAssignments()->create([
            'reviewer_id' => $reviewer->id,
            'assigned_by' => $admin->id,
            'assignment_status' => PkmReviewerAssignment::STATUS_PENDING_CONFLICT,
            'conflict_status' => PkmReviewerAssignment::CONFLICT_UNDECLARED,
            'is_active' => true,
        ]);
        $this->logger->log($admin, 'pkm.reviewer.assigned', "Menugaskan reviewer untuk proposal {$submission->title}.", $assignment);

        return $assignment;
    }

    public function declareConflict(PkmReviewerAssignment $assignment, User $reviewer, bool $hasConflict, ?string $notes): PkmReviewerAssignment
    {
        $this->assertReviewer($assignment, $reviewer);
        if ($assignment->assignment_status !== PkmReviewerAssignment::STATUS_PENDING_CONFLICT) {
            throw ValidationException::withMessages(['conflict' => 'Deklarasi konflik untuk penugasan ini sudah dikirim.']);
        }
        if ($assignment->submission->status !== PkmStatus::InternalSelection) {
            throw ValidationException::withMessages(['conflict' => 'Tahap review proposal sudah ditutup.']);
        }

        $assignment->update([
            'assignment_status' => $hasConflict ? PkmReviewerAssignment::STATUS_CONFLICTED : PkmReviewerAssignment::STATUS_ASSIGNED,
            'conflict_status' => $hasConflict ? PkmReviewerAssignment::CONFLICT_PRESENT : PkmReviewerAssignment::CONFLICT_NONE,
            'conflict_notes' => $notes,
            'conflict_declared_at' => now(),
            'is_active' => ! $hasConflict,
        ]);
        $this->logger->log(
            $reviewer,
            'pkm.reviewer.conflict_declared',
            $hasConflict ? 'Reviewer menyatakan konflik kepentingan.' : 'Reviewer menyatakan tidak ada konflik kepentingan.',
            $assignment,
            ['conflict_status' => $assignment->conflict_status, 'notes' => $notes],
        );

        return $assignment->refresh();
    }

    /** @param array{decision:string,notes:?string,scores:array<int,array{criterion_id:int,score:numeric,comment?:?string}>} $data */
    public function submitReview(PkmReviewerAssignment $assignment, User $reviewer, array $data): PkmReview
    {
        $this->assertReviewer($assignment, $reviewer);
        if ($assignment->assignment_status !== PkmReviewerAssignment::STATUS_ASSIGNED
            || $assignment->conflict_status !== PkmReviewerAssignment::CONFLICT_NONE
            || $assignment->review()->exists()) {
            throw ValidationException::withMessages(['review' => 'Penugasan belum dapat dinilai atau penilaian sudah dikunci.']);
        }
        $this->assertSubmissionStatus($assignment->submission, PkmStatus::InternalSelection);

        $criteria = PkmRubricCriterion::query()
            ->where('period_id', $assignment->submission->team->period_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('id');
        $scores = collect($data['scores'])->keyBy(fn (array $score) => (int) $score['criterion_id']);

        if ($criteria->isEmpty() || $scores->keys()->sort()->values()->all() !== $criteria->keys()->sort()->values()->all()) {
            throw ValidationException::withMessages(['scores' => 'Nilai harus diisi tepat satu kali untuk setiap kriteria aktif.']);
        }
        foreach ($scores as $criterionId => $score) {
            if ((float) $score['score'] > (float) $criteria->get($criterionId)->maximum_score) {
                throw ValidationException::withMessages(["scores.{$criterionId}.score" => 'Nilai melebihi skor maksimum kriteria.']);
            }
        }

        return DB::transaction(function () use ($assignment, $data, $scores) {
            $review = $assignment->review()->create([
                'recommendation' => $data['decision'],
                'notes' => $data['notes'] ?? null,
                'total_score' => $scores->sum(fn (array $score) => (float) $score['score']),
                'submitted_at' => now(),
                'locked_at' => now(),
            ]);
            foreach ($scores as $score) {
                $review->scores()->create([
                    'criterion_id' => $score['criterion_id'],
                    'score' => $score['score'],
                    'comment' => $score['comment'] ?? null,
                ]);
            }
            $assignment->update(['assignment_status' => PkmReviewerAssignment::STATUS_COMPLETED]);
            $this->logger->log(
                $assignment->reviewer,
                'pkm.review.submitted',
                "Penilaian proposal {$assignment->submission->title} dikirim dan dikunci.",
                $review,
                ['total_score' => $review->total_score, 'recommendation' => $review->recommendation],
            );

            return $review->load('scores.criterion');
        });
    }

    public function assertReadyForInternalDecision(PkmSubmission $submission): void
    {
        $assignments = $submission->reviewerAssignments()->where('is_active', true)->get();
        if ($assignments->isEmpty()
            || $assignments->contains(fn (PkmReviewerAssignment $assignment) => $assignment->assignment_status !== PkmReviewerAssignment::STATUS_COMPLETED
                || $assignment->conflict_status !== PkmReviewerAssignment::CONFLICT_NONE)) {
            throw ValidationException::withMessages(['reviewers' => 'Semua reviewer aktif harus menyatakan konflik kepentingan dan mengirim penilaian sebelum hasil seleksi internal dicatat.']);
        }
    }

    private function assertReviewer(PkmReviewerAssignment $assignment, User $reviewer): void
    {
        if ($assignment->reviewer_id !== $reviewer->id || ! $assignment->is_active) {
            abort(403);
        }
    }

    private function assertSubmissionStatus(PkmSubmission $submission, PkmStatus $expected): void
    {
        if ($submission->status !== $expected) {
            throw ValidationException::withMessages(['status' => 'Proposal tidak berada pada tahap review yang dapat dikelola.']);
        }
    }
}
