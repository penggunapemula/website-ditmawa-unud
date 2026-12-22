<?php

namespace App\Modules\Chat\Services;

use App\Enums\UserRole;
use App\Models\User;
use App\Modules\PKM\Models\PkmSupervisor;
use App\Modules\PKM\Models\PkmTeamMember;
use App\Modules\Prestasi\Models\Achievement;
use App\Modules\Prestasi\Models\AchievementMember;
use Illuminate\Support\Collection;

/**
 * Aturan hubungan pengguna: siapa boleh memulai percakapan dengan siapa.
 * - Bimbingan mahasiswa HANYA dengan dosen pembimbingnya (prestasi/PKM). Mahasiswa tidak dapat
 *   memulai percakapan dengan admin maupun mahasiswa lain; admin pun tidak memulai chat dengan mahasiswa
 *   (informasi umum disampaikan lewat Pengumuman).
 * - Admin <-> dosen diperbolehkan.
 */
class ChatContactResolver
{
    public function canContact(User $from, User $to): bool
    {
        if ($from->id === $to->id || ! $to->is_active) {
            return false;
        }
        if ($from->isMahasiswa() && ! $to->isDosen() || $to->isMahasiswa() && ! $from->isDosen()) {
            return false;
        }
        if ($from->isAdmin() || $to->isAdmin()) {
            return true;
        }
        if ($from->isMahasiswa() && $to->isDosen()) {
            return $this->lecturerIdsFor($from)->contains($to->id);
        }
        if ($from->isDosen() && $to->isMahasiswa()) {
            return $this->studentIdsFor($from)->contains($to->id);
        }

        return false;
    }

    /** @return Collection<int, User> */
    public function contactableUsers(User $user): Collection
    {
        $query = User::where('id', '!=', $user->id)->where('is_active', true)->orderBy('name');

        return match ($user->role) {
            UserRole::Admin => $query->where('role', '!=', UserRole::Mahasiswa->value)->get(),
            UserRole::Dosen => $query->where(fn ($q) => $q->where('role', 'admin')->orWhereIn('id', $this->studentIdsFor($user)))->get(),
            // Mahasiswa: hanya dosen pembimbingnya.
            UserRole::Mahasiswa => $query->where('role', UserRole::Dosen->value)->whereIn('id', $this->lecturerIdsFor($user))->get(),
        };
    }

    /** Dosen yang membimbing mahasiswa ini (prestasi atau PKM). */
    public function lecturerIdsFor(User $student): Collection
    {
        $achievement = Achievement::visibleTo($student)->whereNotNull('supervisor_id')->pluck('supervisor_id');
        $pkm = PkmSupervisor::whereHas('team.members', fn ($q) => $q->where('user_id', $student->id))->pluck('lecturer_id');

        return $achievement->merge($pkm)->unique()->values();
    }

    /** Mahasiswa yang dibimbing dosen ini. */
    public function studentIdsFor(User $lecturer): Collection
    {
        $own = Achievement::where('supervisor_id', $lecturer->id)->pluck('student_id');
        $members = AchievementMember::whereHas('achievement', fn ($q) => $q->where('supervisor_id', $lecturer->id))->pluck('user_id');
        $pkm = PkmTeamMember::whereHas('team.supervisors', fn ($q) => $q->where('lecturer_id', $lecturer->id))->pluck('user_id');

        return $own->merge($members)->merge($pkm)->unique()->values();
    }
}
