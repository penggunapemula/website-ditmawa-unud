<?php

return [
    'service_categories' => ['Kesejahteraan', 'Penalaran dan Kreativitas', 'Minat dan Bakat', 'Kewirausahaan', 'Organisasi', 'Karier'],
    'link_categories' => ['Kemahasiswaan', 'Beasiswa dan keuangan', 'Akademik dan akun', 'Karier dan alumni', 'Universitas', 'Nasional'],
    'faculties' => ['Ilmu Budaya', 'Kedokteran', 'Hukum', 'Teknik', 'Ekonomi dan Bisnis', 'Teknologi Pertanian', 'Pertanian', 'Peternakan', 'Matematika dan Ilmu Pengetahuan Alam', 'Kedokteran Hewan', 'Pariwisata', 'Ilmu Sosial dan Ilmu Politik', 'Kelautan dan Perikanan', 'Pascasarjana'],
    'interests' => ['Penalaran', 'Seni dan budaya', 'Olahraga', 'Kerohanian', 'Sosial', 'Kewirausahaan', 'Kepemimpinan'],
    // Susunan menu bawaan; setelah di-seed, sumbernya adalah Menu Website di operator.
    'menu' => [
        'Beranda' => 'home',
        'Tentang' => ['directorate.profile', 'directorate.organization'],
        'Layanan' => ['public.services', 'scholarships.index', 'pkm.public.index', 'organizations.index', 'public.flow', 'public.counseling'],
        'Informasi' => ['public.news.index', 'public.announcements', 'public.agenda', 'public.calendar', 'public.guide', 'public.gallery', 'public.documents', 'public.faq'],
        'Prestasi' => ['prestasi.public.index', 'stories.index'],
        'Statistik' => 'statistics',
        'Sistem Informasi' => 'public.systems',
        'Kontak' => ['public.contact', 'aspirations.create'],
    ],
    // Halaman yang dapat dipilih pada Menu Website.
    'pages' => [
        'home' => 'Beranda', 'directorate.profile' => 'Profil', 'directorate.organization' => 'Organisasi',
        'public.services' => 'Katalog Layanan', 'scholarships.index' => 'Beasiswa', 'pkm.public.index' => 'PKM', 'organizations.index' => 'Ormawa dan UKM', 'public.flow' => 'Alur Pendaftaran', 'public.counseling' => 'Konseling', 'public.finder' => 'Pencari Layanan', 'public.checklist' => 'Cek Kelengkapan Berkas',
        'public.news.index' => 'Berita', 'public.announcements' => 'Pengumuman', 'public.agenda' => 'Agenda', 'public.calendar' => 'Kalender Tenggat', 'public.guide' => 'Panduan Mahasiswa Baru', 'public.gallery' => 'Galeri', 'public.documents' => 'Dokumen', 'public.faq' => 'Tanya Jawab',
        'prestasi.public.index' => 'Daftar Prestasi', 'stories.index' => 'Cerita Mahasiswa', 'statistics' => 'Statistik', 'public.systems' => 'Sistem Informasi', 'public.contact' => 'Kontak', 'aspirations.create' => 'Aspirasi dan Pengaduan',
    ],
];
