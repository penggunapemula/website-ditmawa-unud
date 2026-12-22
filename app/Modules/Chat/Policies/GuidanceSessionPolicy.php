<?php

namespace App\Modules\Chat\Policies;

use App\Models\User;
use App\Modules\Chat\Models\GuidanceSession;

class GuidanceSessionPolicy
{
    public function view(User $user, GuidanceSession $s): bool
    {
        return in_array($user->id, [$s->student_id, $s->lecturer_id], true);
    }

    /** Hanya dosen pembimbing pada sesi tersebut yang dapat memutuskan/menyelesaikan. */
    public function decide(User $user, GuidanceSession $s): bool
    {
        return $user->isDosen() && $s->lecturer_id === $user->id;
    }

    public function cancel(User $user, GuidanceSession $s): bool
    {
        return $this->view($user, $s) && $s->status->isOpen();
    }
}
