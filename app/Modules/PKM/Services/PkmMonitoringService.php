<?php

namespace App\Modules\PKM\Services;

use App\Models\User;
use App\Modules\PKM\Models\PkmMonitoringAssignment;
use App\Modules\PKM\Models\PkmMonitoringEntry;
use App\Modules\PKM\Models\PkmMonitoringEvidence;
use App\Modules\PKM\Models\PkmSubmission;
use App\Support\ActivityLogger;
use App\Support\PrivateFileStorage;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PkmMonitoringService
{
    public function __construct(private ActivityLogger $activityLogger, private PrivateFileStorage $files) {}

    public function canView(User $user, PkmSubmission $submission): bool
    {
        return $user->is_active && (
            $user->isAdmin()
            || ($user->isMahasiswa() && $submission->team->hasMember($user))
            || ($user->isDosen() && (
                $submission->team->isSupervisedBy($user)
                || $submission->monitoringAssignments()->where('mentor_id', $user->id)->where('is_active', true)->exists()
            ))
        );
    }

    public function assignMentor(User $actor, PkmSubmission $submission, User $mentor): PkmMonitoringAssignment
    {
        if (! $actor->is_active || ! $actor->isAdmin()) {
            throw new AuthorizationException();
        }
        if (! $mentor->isDosen() || ! $mentor->is_active) {
            throw ValidationException::withMessages(['mentor_id' => 'Pilih dosen aktif sebagai mentor.']);
        }

        return DB::transaction(function () use ($actor, $submission, $mentor) {
            $assignment = $submission->monitoringAssignments()->updateOrCreate(
                ['mentor_id' => $mentor->id],
                ['assigned_by' => $actor->id, 'is_active' => true, 'assigned_at' => now()],
            );
            $this->activityLogger->log($actor, 'pkm.monitoring.mentor_assigned', "Mentor {$mentor->name} ditugaskan untuk proposal PKM.", $submission, [
                'mentor_id' => $mentor->id,
            ]);

            return $assignment;
        });
    }

    public function addEntry(User $actor, PkmSubmission $submission, array $data, array $evidence = []): PkmMonitoringEntry
    {
        $kind = $data['kind'];
        $isMember = $actor->is_active && $actor->isMahasiswa() && $submission->team->hasMember($actor);
        $isCoach = $this->canManageCoaching($actor, $submission);

        if ($kind === 'progress_report' && ! $isMember) {
            throw new AuthorizationException();
        }
        if ($kind !== 'progress_report' && $kind !== 'follow_up' && ! $isCoach) {
            throw new AuthorizationException();
        }
        if ($kind === 'follow_up' && ! ($isMember || $isCoach)) {
            throw new AuthorizationException();
        }
        if ($kind === 'action_item' && blank($data['assigned_to'] ?? null)) {
            throw ValidationException::withMessages(['assigned_to' => 'Tentukan penanggung jawab tindak lanjut.']);
        }

        $parent = null;
        if ($kind === 'follow_up' || ($kind === 'progress_report' && filled($data['parent_id'] ?? null))) {
            $parentKind = $kind === 'follow_up' ? 'finding' : 'milestone';
            $parent = PkmMonitoringEntry::query()
                ->where('submission_id', $submission->id)
                ->where('kind', $parentKind)
                ->find($data['parent_id'] ?? null);
            if (! $parent) {
                $message = $kind === 'follow_up'
                    ? 'Pilih temuan pada proposal ini untuk ditindaklanjuti.'
                    : 'Pilih milestone pada proposal ini untuk laporan progres.';
                throw ValidationException::withMessages(['parent_id' => $message]);
            }
        }

        $assigneeId = $data['assigned_to'] ?? null;
        if ($assigneeId && ! $submission->team->members()->where('user_id', $assigneeId)->exists()) {
            throw ValidationException::withMessages(['assigned_to' => 'Penanggung jawab harus merupakan anggota tim proposal.']);
        }

        $assignment = $submission->monitoringAssignments()
            ->where('mentor_id', $actor->id)
            ->where('is_active', true)
            ->first();

        return DB::transaction(function () use ($actor, $submission, $data, $evidence, $kind, $parent, $assignment) {
            $entry = $submission->monitoringEntries()->create([
                'assignment_id' => $assignment?->id,
                'parent_id' => $parent?->id,
                'created_by' => $actor->id,
                'assigned_to' => $data['assigned_to'] ?? null,
                'kind' => $kind,
                'title' => $data['title'],
                'body' => $data['body'] ?? null,
                'due_at' => $data['due_at'] ?? null,
                'progress_percent' => $data['progress_percent'] ?? null,
                'severity' => $data['severity'] ?? null,
                'status' => 'open',
            ]);
            foreach ($evidence as $file) {
                $entry->evidence()->create($this->files->store($file, "pkm/{$submission->id}/monitoring") + [
                    'uploaded_by' => $actor->id,
                ]);
            }
            $this->activityLogger->log($actor, 'pkm.monitoring.entry_created', "Aktivitas Monev PKM ({$kind}) dicatat.", $entry, [
                'submission_id' => $submission->id,
            ]);

            return $entry;
        });
    }

    public function completeEntry(User $actor, PkmSubmission $submission, PkmMonitoringEntry $entry): void
    {
        if ($entry->submission_id !== $submission->id || ! in_array($entry->kind, ['action_item', 'milestone', 'follow_up'], true)) {
            throw ValidationException::withMessages(['entry' => 'Aktivitas ini tidak dapat ditandai selesai.']);
        }

        $isAssignedUser = $actor->is_active
            && $actor->isMahasiswa()
            && ($entry->assigned_to === $actor->id || $entry->created_by === $actor->id);
        $canManage = $this->canManageCoaching($actor, $submission);
        if (! $isAssignedUser && ! $canManage) {
            throw new AuthorizationException();
        }
        if ($entry->status === 'completed') {
            throw ValidationException::withMessages(['entry' => 'Aktivitas ini sudah selesai.']);
        }

        DB::transaction(function () use ($actor, $entry) {
            $entry->update(['status' => 'completed', 'completed_at' => now()]);
            $this->activityLogger->log($actor, 'pkm.monitoring.entry_completed', 'Aktivitas Monev PKM ditandai selesai.', $entry);
        });
    }

    private function canManageCoaching(User $actor, PkmSubmission $submission): bool
    {
        return $actor->is_active && (
            $actor->isAdmin()
            || ($actor->isDosen() && (
                $submission->team->isSupervisedBy($actor)
                || $submission->monitoringAssignments()->where('mentor_id', $actor->id)->where('is_active', true)->exists()
            ))
        );
    }
}
