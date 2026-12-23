# Sistem Informasi Kemahasiswaan — Universitas Udayana

Platform layanan kemahasiswaan terintegrasi (Laravel 12, Modular Monolith, Blade, Tailwind CSS 4, Vite).
Tampilan mengikuti identitas SIMAK-NG UNUD (sidebar gelap, header merah berpola, aksen oranye) dengan sentuhan
kaca ala iOS, responsif hingga ponsel.

| Modul | Isi |
|---|---|
| Prestasi | Pengajuan, verifikasi dosen & admin, galeri publik |
| PKM | Tim, proposal, seleksi; dosen pembimbing disaring per skema dan fakultas |
| Chat & Bimbingan | Bimbingan hanya mahasiswa ↔ dosen pembimbing, lampiran, jadwal & logbook |
| Lintas modul | Dashboard per role, pusat dokumen, pengumuman, pencarian global, riwayat aktivitas, laporan + ekspor CSV, pengelolaan pengguna |
| Website Direktorat | Berita dan konten CMS, laporan tren Prestasi/PKM/P2MW/Pilmapres dengan filter 1/6/12 bulan, ekspor PDF, serta inbox live chat operator |

Role: **Admin, Dosen, Mahasiswa**.

**Tanpa login ulang:** saat dipasang di SIMAK-NG, pengguna masuk otomatis lewat token SSO dari SIMAK (`SIMAK_AUTH_MODE=simak`). Lihat [Integrasi SIMAK](docs/INTEGRASI-SIMAK.md).

## Mulai cepat
```bash
composer install && composer update --lock
cp .env.example .env && php artisan key:generate   # lewati bila sudah punya .env
php artisan migrate
php artisan db:seed --class=PkmSchemeSeeder
php artisan db:seed --class=AnnouncementSeeder
php artisan db:seed --class=UserSeeder && php artisan db:seed --class=DemoDataSeeder   # opsional: akun & data contoh
npm install && npm run build
php artisan serve
```

Dokumentasi: [Integrasi SIMAK](docs/INTEGRASI-SIMAK.md) · [Instalasi](docs/PANDUAN-INSTALASI.md) · [Struktur proyek](docs/STRUKTUR-PROYEK.md) · [Bimbingan & PKM](docs/BIMBINGAN-DAN-PKM.md)

## Menjalankan versi ini
```bash
composer install
cp .env.example .env && php artisan key:generate
php artisan migrate && php artisan db:seed && php artisan db:seed --class=KontenContohSeeder
php artisan storage:link && php artisan serve
```
Akun demo (kata sandi `password`): admin@unud.ac.id, mahasiswa1@student.unud.ac.id, dosen1@unud.ac.id. Ganti sebelum dipakai sungguhan.

Operator dapat membuka **Kontak → Portal Operator** atau masuk melalui `/operator/dashboard`. Halaman **Laporan & Analitik** menyediakan filter program dan periode (1 bulan, 6 bulan, atau 1 tahun) serta unduhan PDF; akses laporan dan inbox live chat dibatasi untuk akun Admin.
