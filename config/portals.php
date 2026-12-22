<?php

// Portal eksternal. Alamat dapat diganti lewat .env.
return [
    ['name' => 'SIMBelmawa PKM', 'desc' => 'Pengusulan dan pelaporan Program Kreativitas Mahasiswa.', 'url' => env('PORTAL_SIMBELMAWA_URL', 'https://simbelmawa.kemdiktisaintek.go.id/pkm/')],
    ['name' => 'PDDikti', 'desc' => 'Pangkalan data perguruan tinggi, dosen, dan mahasiswa.', 'url' => env('PORTAL_PDDIKTI_URL', 'https://pddikti.kemdiktisaintek.go.id')],
    ['name' => 'Universitas Udayana', 'desc' => 'Laman resmi universitas.', 'url' => env('PORTAL_UNUD_URL', 'https://www.unud.ac.id')],
];
