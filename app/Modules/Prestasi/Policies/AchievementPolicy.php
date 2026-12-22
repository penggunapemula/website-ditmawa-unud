<?php

namespace App\Modules\Prestasi\Policies;

use App\Modules\Prestasi\Enums\AchievementStatus;
use App\Models\User;
use App\Modules\Prestasi\Models\Achievement;

class AchievementPolicy
{
    public function view(User $user, Achievement $a): bool
    {
        return $user->isAdmin()
            || ($user->isDosen() && $a->supervisor_id === $user->id)
            || ($user->isMahasiswa() && $a->involves($user));
    }

    /** Mahasiswa hanya dapat mengubah prestasinya sendiri (pengaju) selama status masih dapat diedit. */
    public function update(User $user, Achievement $a): bool
    {
        return $user->isMahasiswa() && $a->student_id === $user->id && $a->status->isEditable();
    }

    public function submit(User $user, Achievement $a): bool
    {
        return $this->update($user, $a);
    }

    /** Dosen hanya memverifikasi pengajuan yang menjadi tanggung jawabnya. */
    public function reviewAsLecturer(User $user, Achievement $a): bool
    {
        return $user->isDosen()
            && $a->supervisor_id === $user->id
            && $a->status === AchievementStatus::WaitingLecturer;
    }

    public function verifyAsAdmin(User $user, Achievement $a): bool
    {
        return $user->isAdmin() && $a->status === AchievementStatus::WaitingAdmin;
    }
}
