<?php

namespace App\Modules\Prestasi\Services;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Enums\ReviewDecision;
use App\Enums\ReviewStage;
use App\Models\User;
use App\Modules\Prestasi\Events\AchievementStatusChanged;
use App\Modules\Prestasi\Models\Achievement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AchievementVerificationService
{
    public function __construct(private AchievementPublicationService $publication) {}

    public function review(Achievement $achievement, User $reviewer, ReviewStage $stage, ReviewDecision $decision, ?string $notes = null): Achievement
    {
        $expected = $stage === ReviewStage::Lecturer ? AchievementStatus::WaitingLecturer : AchievementStatus::WaitingAdmin;

        if ($achievement->status !== $expected) {
            throw ValidationException::withMessages(['decision' => 'Pengajuan tidak berada pada tahap verifikasi ini.']);
        }

        $to = $this->target($stage, $decision);

        return DB::transaction(function () use ($achievement, $reviewer, $stage, $decision, $notes, $to) {
            $from = $achievement->status;

            $achievement->verifications()->create([
                'verifier_id' => $reviewer->id, 'stage' => $stage->value, 'decision' => $decision->value, 'notes' => $notes,
            ]);
            $achievement->update(['status' => $to]);
            $achievement->histories()->create([
                'from_status' => $from->value, 'to_status' => $to->value, 'changed_by' => $reviewer->id, 'note' => $notes,
            ]);

            if ($to === AchievementStatus::Approved) {
                $this->publication->publish($achievement);
            }

            AchievementStatusChanged::dispatch($achievement, $from, $to, $reviewer, $notes);

            return $achievement;
        });
    }

    private function target(ReviewStage $stage, ReviewDecision $decision): AchievementStatus
    {
        return match (true) {
            $stage === ReviewStage::Lecturer && $decision === ReviewDecision::Approved => AchievementStatus::WaitingAdmin,
            $stage === ReviewStage::Lecturer && $decision === ReviewDecision::NeedsRevision => AchievementStatus::RevisionLecturer,
            $stage === ReviewStage::Lecturer => AchievementStatus::RejectedLecturer,
            $decision === ReviewDecision::Approved => AchievementStatus::Approved,
            $decision === ReviewDecision::NeedsRevision => AchievementStatus::RevisionAdmin,
            default => AchievementStatus::RejectedAdmin,
        };
    }
}
