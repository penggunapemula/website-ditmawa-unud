<?php

use App\Models\News;

beforeEach(fn () => $this->seed());

it('membuka semua halaman publik', function (string $path) {
    $this->get($path)->assertOk();
})->with([
    '/', '/direktorat/profil', '/direktorat/struktur-organisasi', '/layanan', '/beasiswa', '/ormawa', '/sistem-informasi',
    '/alur-pendaftaran', '/pencari-layanan', '/cek-berkas', '/konseling', '/panduan-mahasiswa-baru', '/berita', '/pengumuman',
    '/agenda', '/kalender-tenggat', '/kalender-tenggat.ics', '/galeri', '/dokumen', '/faq', '/pencarian?q=beasiswa', '/pencarian?q=a',
    '/cerita', '/prestasi-publik', '/pkm-publik', '/statistik', '/statistik/pratinjau', '/statistik/csv', '/kontak', '/aspirasi',
    '/aspirasi/lacak', '/pengingat', '/kebijakan-privasi', '/luring', '/sitemap.xml', '/layanan/ekspor/csv', '/layanan/ekspor/pdf',
]);

it('tidak menampilkan floating button Tanya AI', function () {
    $this->get('/')
        ->assertOk()
        ->assertDontSee('chat-fab');
});

it('mengalihkan alamat lama', function () {
    $this->get('/direktorat/tentang')->assertRedirect('/direktorat/profil');
    $this->get('/ruang-mahasiswa')->assertRedirect('/');
});

it('menampilkan halaman 404 berbahasa Indonesia', function () {
    $this->get('/tidak-ada')->assertNotFound()->assertSee('Ke beranda');
});

it('tidak menampilkan berita draf', function () {
    $news = News::forceCreate(['title' => 'Rahasia', 'slug' => 'rahasia', 'content' => 'isi', 'status' => 'draft']);

    $this->get(route('public.news.show', $news))->assertNotFound();
});

it('tidak menyediakan pendaftaran akun', function () {
    $this->get('/register')->assertNotFound();
    $this->get('/operator/daftar')->assertNotFound();
});
