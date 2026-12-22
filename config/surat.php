<?php

return [
    /*
    | Kop surat pada PDF. Ubah lewat .env bila diperlukan.
    */
    'letterhead' => [
        'institution' => env('SURAT_INSTITUTION', 'UNIVERSITAS UDAYANA'),
        'address' => env('SURAT_ADDRESS', 'Kampus Bukit Jimbaran, Kuta Selatan, Kabupaten Badung, Bali 80361'),
        'place' => env('SURAT_PLACE', 'Denpasar'),
    ],

    /* Zona waktu tampilan (basis data tetap menyimpan UTC). */
    'timezone' => env('SURAT_TIMEZONE', 'Asia/Makassar'),
    'timezone_label' => env('SURAT_TIMEZONE_LABEL', 'WITA'),

    /*
    | Penyedia tanda tangan elektronik.
    |   internal : persetujuan elektronik internal (audit log + hash dokumen). BUKAN TTE tersertifikasi.
    |   psre     : integrasi penyelenggara sertifikasi elektronik (belum tersedia; lihat
    |              App\Modules\Surat\Services\Signing\PsreSignatureProvider).
    */
    'signature_provider' => env('SURAT_SIGNATURE_PROVIDER', 'internal'),

    'uploads' => [
        'max_kb' => 5120,
        'mimes' => ['pdf', 'jpg', 'jpeg', 'png'],
    ],
];
