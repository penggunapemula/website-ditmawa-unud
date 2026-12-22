<?php

namespace App\Modules\PKM\Policies;

use App\Models\User;
use App\Modules\PKM\Models\PkmTeam;

class PkmTeamPolicy
{
    public function view(User $user, PkmTeam $team): bool
    {
        return $user->isAdmin()
            || ($user->isDosen() && $team->isSupervisedBy($user))
            || ($user->isMahasiswa() && $team->hasMember($user));
    }

    public function manage(User $user, PkmTeam $team): bool
    {
        return $user->isMahasiswa() && $team->leader_id === $user->id;
    }
}
