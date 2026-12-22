<?php

namespace App\Modules\PKM\Services;

use App\Models\User;
use App\Modules\PKM\Models\PkmScheme;
use Illuminate\Support\Collection;

/**
 * Dosen pembimbing PKM harus (1) dosen aktif di fakultas yang sama dengan ketua tim dan
 * (2) ditetapkan Admin dapat membimbing skema yang dipilih (K, GFT, KC, RE, dst.).
 */
class SupervisorEligibility
{
    public function facultyIdOf(User $student): ?int
    {
        return $student->studentProfile?->studyProgram?->faculty_id;
    }

    /** @return Collection<int,User> */
    public function lecturersFor(PkmScheme $scheme, User $student): Collection
    {
        $facultyId = $this->facultyIdOf($student);
        if (! $facultyId) {
            return collect();
        }

        return $scheme->lecturers()->with('lecturerProfile')
            ->where('users.is_active', true)->where('users.role', 'dosen')
            ->whereHas('lecturerProfile', fn ($q) => $q->where('faculty_id', $facultyId))
            ->orderBy('users.name')->get();
    }

    public function isEligible(User $lecturer, PkmScheme $scheme, User $student): bool
    {
        return $this->lecturersFor($scheme, $student)->contains('id', $lecturer->id);
    }

    /**
     * Peta skema → dosen yang layak, untuk form tim (disaring ulang di server saat disimpan).
     *
     * @param  Collection<int,PkmScheme>  $schemes
     * @return array<int,array<int,array{id:int,name:string,nidn:?string,expertise:?string}>>
     */
    public function mapFor(Collection $schemes, User $student): array
    {
        return $schemes->mapWithKeys(fn (PkmScheme $s) => [
            $s->id => $this->lecturersFor($s, $student)->map(fn (User $u) => [
                'id' => $u->id, 'name' => $u->name,
                'nidn' => $u->lecturerProfile?->nidn, 'expertise' => $u->lecturerProfile?->expertise,
            ])->values()->all(),
        ])->all();
    }
}
