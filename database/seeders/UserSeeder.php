<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Akun demo (kata sandi: "password"). Ganti sebelum produksi. */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@unud.ac.id'], ['name' => 'Admin Kemahasiswaan', 'password' => 'password', 'role' => UserRole::Admin, 'is_active' => true]);

        $faculty = Faculty::where('code', 'FT')->first();
        foreach ([['dosen1@unud.ac.id', 'Dr. I Made Dosen Satu', '0011223301', 'Rekayasa perangkat lunak, sistem informasi', ['PKM-K', 'PKM-GFT', 'PKM-KC', 'PKM-RE']], ['dosen2@unud.ac.id', 'Dr. Ni Luh Dosen Dua', '0011223302', 'Jaringan, keamanan siber, IoT', ['PKM-PM', 'PKM-PI', 'PKM-AI', 'PKM-RSH']], ['dosen3@unud.ac.id', 'Dr. Ketut Dosen Tiga', '0011223303', 'Kecerdasan buatan, data science', ['PKM-GFT', 'PKM-KC', 'PKM-AI', 'PKM-VGK', 'PKM-K']]] as [$email, $name, $nidn, $expertise, $schemeCodes]) {
            $u = User::updateOrCreate(['email' => $email], ['name' => $name, 'password' => 'password', 'role' => UserRole::Dosen, 'is_active' => true]);
            $u->lecturerProfile()->updateOrCreate([], ['nidn' => $nidn, 'faculty_id' => $faculty?->id, 'expertise' => $expertise]);
            // Skema PKM yang dibimbing (hanya skema yang sudah ada; PkmSchemeSeeder dijalankan sebelum UserSeeder bila tersedia).
            $u->pkmSchemes()->syncWithoutDetaching(\App\Modules\PKM\Models\PkmScheme::whereIn('code', $schemeCodes)->pluck('id'));
        }

        $prodi = StudyProgram::where('code', 'TI')->first();
        foreach ([1, 2, 3, 4] as $i) {
            $u = User::updateOrCreate(['email' => "mahasiswa{$i}@student.unud.ac.id"], ['name' => "Mahasiswa Contoh {$i}", 'password' => 'password', 'role' => UserRole::Mahasiswa, 'is_active' => true]);
            $u->studentProfile()->updateOrCreate([], ['nim' => '2508561'.str_pad((string) $i, 3, '0', STR_PAD_LEFT), 'study_program_id' => $prodi?->id, 'entry_year' => 2025]);
        }
    }
}
