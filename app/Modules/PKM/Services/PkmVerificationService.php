<?php

namespace App\Modules\PKM\Services;

use App\Modules\PKM\Enums\PkmStatus;
use App\Enums\ReviewDecision;
use App\Enums\ReviewStage;
use App\Models\User;
use App\Modules\PKM\Events\PkmStatusChanged;
use App\Modules\PKM\Models\PkmSubmission;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PkmVerificationService
{
    public function review(PkmSubmission $submission, User $reviewer, ReviewStage $stage, ReviewDecision $decision, ?string $notes = null): PkmSubmission
    {
        $expected = $stage === ReviewStage::Lecturer ? PkmStatus::WaitingLecturer : PkmStatus::WaitingAdmin;

        if ($submission->status !== $expected) {
            throw ValidationException::withMessages(['decision' => 'Proposal tidak berada pada tahap verifikasi ini.']);
        }

        $to = $this->target($stage, $decision);

        return DB::transaction(function () use ($submission, $reviewer, $stage, $decision, $notes, $to) {
            $from = $submission->status;

            $submission->verifications()->create([
                'verifier_id' => $reviewer->id, 'stage' => $stage->value, 'decision' => $decision->value, 'notes' => $notes,
            ]);
            $submission->update(['status' => $to]);
            $submission->histories()->create([
                'from_status' => $from->value, 'to_status' => $to->value, 'changed_by' => $reviewer->id, 'note' => $notes,
            ]);

            PkmStatusChanged::dispatch($submission, $from, $to, $reviewer, $notes);

            return $submission;
        });
    }

    private function target(ReviewStage $stage, ReviewDecision $decision): PkmStatus
    {
        return match (true) {
            $stage === ReviewStage::Lecturer && $decision === ReviewDecision::Approved => PkmStatus::WaitingAdmin,
            $stage === ReviewStage::Lecturer && $decision === ReviewDecision::NeedsRevision => PkmStatus::RevisionLecturer,
            $stage === ReviewStage::Lecturer => PkmStatus::RejectedLecturer,
            $decision === ReviewDecision::Approved => PkmStatus::InternalSelection,
            $decision === ReviewDecision::NeedsRevision => PkmStatus::RevisionAdmin,
            default => PkmStatus::RejectedAdmin,
        };
    }
}
