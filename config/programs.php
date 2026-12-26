<?php

// Daftar program. Cocokkan dengan pedoman tahun berjalan sebelum dipublikasikan.
$make = fn (array $rows) => array_map(fn ($r) => array_combine(['code', 'name', 'description', 'participant'], $r), $rows);

return [
    'PKM' => ['title' => 'Program Kreativitas Mahasiswa', 'items' => $make([
        ['PKM-RE', 'Riset Eksakta', 'Riset untuk menjawab persoalan sains dan teknologi.', 'Tim'],
        ['PKM-RSH', 'Riset Sosial Humaniora', 'Riset perilaku sosial, ekonomi, dan budaya.', 'Tim'],
        ['PKM-K', 'Kewirausahaan', 'Merintis produk usaha berbasis iptek.', 'Tim'],
        ['PKM-PM', 'Pengabdian kepada Masyarakat', 'Solusi bersama mitra masyarakat nonprofit.', 'Tim'],
        ['PKM-PI', 'Penerapan Iptek', 'Solusi teknologi untuk mitra usaha.', 'Tim'],
        ['PKM-KC', 'Karsa Cipta', 'Rancang bangun purwarupa fungsional.', 'Tim'],
        ['PKM-KI', 'Karya Inovatif', 'Pengembangan karya inovatif yang fungsional.', 'Tim'],
        ['PKM-VGK', 'Video Gagasan Konstruktif', 'Gagasan solutif dalam bentuk video.', 'Tim'],
        ['PKM-GFT', 'Gagasan Futuristik Tertulis', 'Gagasan tertulis untuk tantangan masa depan.', 'Tim'],
        ['PKM-AI', 'Artikel Ilmiah', 'Artikel ilmiah dari kegiatan yang telah selesai.', 'Tim'],
    ])],
    'PPKO' => ['title' => 'Penguatan Kapasitas Organisasi Kemahasiswaan', 'items' => $make([
        ['PPKO-DC', 'Desa Cerdas', 'Penguatan layanan dan literasi digital desa.', 'Ormawa'],
        ['PPKO-DS', 'Desa Sehat', 'Peningkatan kesehatan masyarakat desa.', 'Ormawa'],
        ['PPKO-DW', 'Desa Wisata', 'Pengembangan potensi wisata desa.', 'Ormawa'],
        ['PPKO-DU', 'Desa Wirausaha', 'Penguatan usaha dan ekonomi desa.', 'Ormawa'],
    ])],
    'P2MW' => ['title' => 'Program Pembinaan Mahasiswa Wirausaha', 'items' => $make([
        ['P2MW-MM', 'Makanan dan Minuman', 'Pembinaan usaha kuliner dan olahan pangan.', 'Tim usaha'],
        ['P2MW-BD', 'Budidaya', 'Usaha pertanian, perikanan, dan peternakan.', 'Tim usaha'],
        ['P2MW-IK', 'Industri Kreatif dan Jasa', 'Usaha seni, budaya, pariwisata, dan jasa.', 'Tim usaha'],
        ['P2MW-MT', 'Manufaktur dan Teknologi Terapan', 'Usaha produk manufaktur dan teknologi.', 'Tim usaha'],
        ['P2MW-BI', 'Bisnis Digital', 'Usaha berbasis aplikasi dan platform digital.', 'Tim usaha'],
    ])],
    'PILMAPRES' => ['title' => 'Pemilihan Mahasiswa Berprestasi', 'items' => $make([
        ['PIL-S', 'Pilmapres Sarjana', 'Seleksi capaian unggulan, gagasan kreatif, dan bahasa Inggris.', 'Perorangan'],
        ['PIL-D', 'Pilmapres Diploma', 'Seleksi mahasiswa vokasi berprestasi beserta karya inovatifnya.', 'Perorangan'],
    ])],
];
