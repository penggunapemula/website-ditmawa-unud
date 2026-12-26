<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OperatorSeeder extends Seeder
{
    /** Akun demo lama yang harus dinonaktifkan; datanya tidak dihapus. */
    private const DEMO = ['admin@unud.ac.id', 'dosen1@unud.ac.id', 'dosen2@unud.ac.id', 'dosen3@unud.ac.id', 'mahasiswa1@student.unud.ac.id', 'mahasiswa2@student.unud.ac.id', 'mahasiswa3@student.unud.ac.id', 'mahasiswa4@student.unud.ac.id'];

    public function run(): void
    {
        User::whereIn('email', self::DEMO)->update(['is_active' => false]);
        $password = config('operator.password');
        if (! $password) {
            $this->command?->warn('OPERATOR_PASSWORD kosong: akun operator tidak dibuat. Jalankan php artisan operator:buat.');

            return;
        }
        User::firstOrCreate(['email' => config('operator.email')], ['name' => config('operator.name'), 'password' => $password, 'role' => 'admin', 'is_active' => true]);
    }
}
