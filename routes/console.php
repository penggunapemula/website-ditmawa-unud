<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Membuat akun operator tanpa memakai akun demo: php artisan operator:buat
\Illuminate\Support\Facades\Artisan::command('operator:buat', function () {
    $email = $this->ask('Email operator');
    $password = $this->secret('Kata sandi (minimal 10 karakter)');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 10) {
        $this->error('Email tidak valid atau kata sandi terlalu pendek.');

        return 1;
    }
    \App\Models\User::updateOrCreate(['email' => $email], ['name' => 'Operator', 'password' => $password, 'role' => \App\Enums\UserRole::Admin, 'is_active' => true]);
    $this->info('Akun operator siap dipakai di /operator/masuk');
})->purpose('Buat atau atur ulang akun operator');
