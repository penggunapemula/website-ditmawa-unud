<?php

namespace App\Support\Simak;

use App\Enums\UserRole;
use App\Models\Faculty;
use App\Models\LecturerProfile;
use App\Models\StudentProfile;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Membuat atau memperbarui akun lokal dari identitas SIMAK-NG (just-in-time provisioning). */
class SimakUserProvisioner
{
    public function provision(SimakIdentity $i): User
    {
        $role = $this->role($i->role);

        return DB::transaction(function () use ($i, $role) {
            $user = $this->existing($i, $role) ?? new User(['password' => Str::random(48)]);

            if ($user->exists && ! $user->is_active) {
                throw new SimakTokenException('Akun Anda dinonaktifkan di aplikasi Kemahasiswaan. Hubungi admin.');
            }

            $user->fill(['name' => $i->name, 'simak_id' => $i->id]);
            if (! $user->exists) {
                $user->email = $i->email;
            }
            if (! $user->exists || config('simak.sso.sync_role')) {
                $user->role = $role;
            }
            $user->is_active = true;
            $user->save();

            $this->syncProfile($user, $i);

            return $user;
        });
    }

    /** Cari akun lokal yang sudah ada: ID SIMAK, lalu email, lalu NIM/NIDN pada profil (mis. dibuat admin sebelum SSO aktif). */
    private function existing(SimakIdentity $i, UserRole $role): ?User
    {
        $user = User::where('simak_id', $i->id)->first() ?? User::where('email', $i->email)->first();
        if ($user) {
            return $user;
        }

        return match ($role) {
            UserRole::Mahasiswa => StudentProfile::where('nim', $i->nim ?? $i->id)->first()?->user,
            UserRole::Dosen => $i->nidn ? LecturerProfile::where('nidn', $i->nidn)->first()?->user : null,
            default => null,
        };
    }

    private function role(string $claim): UserRole
    {
        $mapped = config('simak.sso.role_map')[$claim] ?? null;

        return $mapped ? UserRole::from($mapped) : throw new SimakTokenException("Peran \"{$claim}\" dari SIMAK-NG tidak dikenali.");
    }

    private function syncProfile(User $user, SimakIdentity $i): void
    {
        if ($user->role === UserRole::Mahasiswa) {
            $program = $i->studyProgramCode ? StudyProgram::where('code', $i->studyProgramCode)->first() : null;
            StudentProfile::updateOrCreate(['user_id' => $user->id], array_filter([
                'nim' => $i->nim ?? $i->id,
                'study_program_id' => $program?->id,
                'entry_year' => $i->entryYear,
                'phone' => $i->phone,
            ], fn ($v) => $v !== null));
        } elseif ($user->role === UserRole::Dosen) {
            $faculty = $i->facultyCode ? Faculty::where('code', $i->facultyCode)->first() : null;
            LecturerProfile::updateOrCreate(['user_id' => $user->id], array_filter([
                'nidn' => $i->nidn,
                'faculty_id' => $faculty?->id,
                'phone' => $i->phone,
            ], fn ($v) => $v !== null));
        }
    }
}
