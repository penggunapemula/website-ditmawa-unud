<?php

/*
|--------------------------------------------------------------------------
| Integrasi SIMAK-NG
|--------------------------------------------------------------------------
| mode = local : login email + kata sandi (pengembangan/demo mandiri).
| mode = simak : tanpa form login. Pengguna sudah masuk di SIMAK-NG; SIMAK
|                mengarahkannya ke /sso?token=... (JWT HS256 berumur pendek).
*/
return [
    'mode' => env('SIMAK_AUTH_MODE', 'local'),

    /* Alamat portal SIMAK-NG: tujuan tombol "Kembali ke SIMAK-NG" dan setelah keluar. */
    'portal_url' => env('SIMAK_PORTAL_URL', 'https://simak-ng.unud.ac.id'),

    'sso' => [
        /* Rahasia bersama (HS256). Wajib diisi di mode simak; buat dengan: php artisan simak:secret */
        'secret' => env('SIMAK_SSO_SECRET'),
        'issuer' => env('SIMAK_SSO_ISSUER', 'simak-ng'),
        'audience' => env('SIMAK_SSO_AUDIENCE', 'kemahasiswaan'),
        /* Toleransi selisih jam server (detik) dan umur maksimum token (detik). */
        'leeway' => (int) env('SIMAK_SSO_LEEWAY', 30),
        'max_lifetime' => (int) env('SIMAK_SSO_MAX_LIFETIME', 300),
        /* Token hanya boleh dipakai sekali (klaim jti). */
        'require_jti' => (bool) env('SIMAK_SSO_REQUIRE_JTI', true),
        /* Perbarui role dari SIMAK pada setiap masuk. Matikan bila role dikelola lokal. */
        'sync_role' => (bool) env('SIMAK_SSO_SYNC_ROLE', true),
        /* Padanan nilai klaim "role" dari SIMAK ke role aplikasi. */
        'role_map' => [
            'mahasiswa' => 'mahasiswa', 'student' => 'mahasiswa',
            'dosen' => 'dosen', 'lecturer' => 'dosen', 'pegawai_dosen' => 'dosen',
            'admin' => 'admin', 'administrator' => 'admin', 'admin_kemahasiswaan' => 'admin',
        ],
        /* Domain email cadangan bila SIMAK tidak mengirim email. */
        'fallback_email_domain' => env('SIMAK_FALLBACK_EMAIL_DOMAIN', 'simak.unud.ac.id'),
    ],

    /* Ditampilkan di dalam SIMAK-NG (iframe)? */
    'embedded' => [
        'enabled' => (bool) env('SIMAK_EMBEDDED', false),
        /* Origin yang boleh membingkai aplikasi, dipisah spasi. Contoh: https://simak-ng.unud.ac.id */
        'frame_ancestors' => env('SIMAK_FRAME_ANCESTORS', 'https://simak-ng.unud.ac.id'),
    ],
];
