<?php

namespace App\Modules\PKM\Policies;

use App\Modules\PKM\Enums\PkmStatus;
use App\Models\User;
use App\Modules\PKM\Models\PkmSubmission;

class PkmSubmissionPolicy
{
    public function view(User $user, PkmSubmission $s): bool
    {
        return $user->isAdmin()
            || ($user->isDosen() && $s->team->isSupervisedBy($user))
            || ($user->isDosen() && $s->status === PkmStatus::InternalSelection && $s->reviewerAssignments()
                ->where('reviewer_id', $user->id)
                ->where('is_active', true)
                ->where('conflict_status', \App\Modules\PKM\Models\PkmReviewerAssignment::CONFLICT_NONE)
                ->exists())
            || ($user->isMahasiswa() && $s->team->hasMember($user));
    }

    /** Hanya ketua tim yang mengubah/mengirim proposal, selama status masih dapat diedit. */
    public function update(User $user, PkmSubmission $s): bool
    {
        return $user->isMahasiswa() && $s->team->leader_id === $user->id && $s->status->isEditable();
    }

    public function submit(User $user, PkmSubmission $s): bool
    {
        return $this->update($user, $s);
    }

    public function reviewAsLecturer(User $user, PkmSubmission $s): bool
    {
        return $user->isDosen() && $s->team->isSupervisedBy($user) && $s->status === PkmStatus::WaitingLecturer;
    }

    public function verifyAsAdmin(User $user, PkmSubmission $s): bool
    {
        return $user->isAdmin() && $s->status === PkmStatus::WaitingAdmin;
    }

    public function manageSelection(User $user, PkmSubmission $s): bool
    {
        return $user->isAdmin();
    }
}
