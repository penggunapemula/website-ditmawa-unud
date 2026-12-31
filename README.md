# Website Direktorat Kemahasiswaan, Universitas Udayana

Website layanan kemahasiswaan: informasi publik tanpa login dan satu area operator untuk mengelola seluruh isinya.

**Teknologi:** Laravel 12, PHP 8.2+, Blade, Tailwind CSS 4, Vite 7, dompdf, Pest 3. JavaScript murni tanpa pustaka antarmuka.

| Beranda | Ponsel |
|---|---|
| ![Beranda](docs/tangkapan-layar/beranda-desktop.jpg) | ![Beranda di ponsel](docs/tangkapan-layar/beranda-ponsel.jpg) |

## Daftar isi

[Pengguna](#pengguna) · [Fitur](#fitur) · [Persyaratan](#persyaratan) · [Instalasi dari nol](#instalasi-dari-nol) · [`.env`](#pengaturan-env) · [Data contoh](#data-contoh) · [Akun operator](#akun-operator) · [Panduan operator](#panduan-operator) · [Asisten AI](#asisten-ai-live-chat) · [Unggah berkas](#unggah-berkas) · [Tes](#tes) · [Deploy](#deploy) · [Cadangan](#cadangan-dan-pemulihan) · [Struktur folder](#struktur-folder) · [Pemecahan masalah](#pemecahan-masalah)

## Pengguna

| Pengguna | Akses |
|---|---|
| Pengunjung | Semua halaman publik, live chat, aspirasi. Tanpa akun |
| Operator | Login di `/operator/masuk`, mengelola seluruh isi website |

Tidak ada pendaftaran akun, akun mahasiswa, atau akun dosen.

## Fitur

**Publik:** beranda, profil dan struktur organisasi, katalog layanan (ekspor CSV/PDF), beasiswa, PKM, Ormawa dan UKM, alur pendaftaran, konseling, berita, pengumuman, agenda, kalender tenggat (.ics), panduan mahasiswa baru, galeri, dokumen, tanya jawab, prestasi, cerita mahasiswa, statistik (PDF/CSV), direktori sistem informasi, kontak, aspirasi bertiket, pencarian, pencari layanan, pengingat di perangkat, halaman luring.

**Interaksi:**

- Saran pencarian langsung, hitung mundur tenggat, tur layanan berbilah progres.
- Bagan organisasi yang bisa dilipat dengan rincian dalam modal; filter layanan dengan sorotan kata.
- Favorit pada Layanan dan Sistem Informasi; syarat beasiswa dibuka di tempat; filter prestasi dan galeri tanpa muat ulang.
- Status dan cincin tenggat beasiswa, daftar periksa tersimpan; mosaik prestasi dan lightbox geser.
- Alur pendaftaran bisa digeser dan posisinya diingat; klik tanggal agenda menyaring daftar.
- Pratinjau dokumen PDF, bagikan, simpan.
- Live chat dengan asisten AI (lihat [Asisten AI](#asisten-ai-live-chat)) atau operator; tombol kembali ke atas dengan penanda kemajuan baca.
- Di ponsel: filter menjadi panel bawah (bottom sheet), tabel menjadi kartu.
- Animasi guliran dan perpindahan halaman hanya di peramban yang mendukung, dan mati bila pengunjung memilih kurangi animasi.

**Operator:** dashboard, pengelolaan semua konten (aksi massal, ubah status dari daftar, pratinjau, jadwal terbit berita dan pengumuman, seret untuk mengurutkan), impor Excel/CSV, pustaka media, live chat dengan template balasan, aspirasi, log aktivitas, Sampah 30 hari, cadangan data, pengaturan, profil akun, lupa kata sandi, keluar otomatis.

## Persyaratan

- PHP 8.2+ dengan ekstensi `gd`, `mbstring`, `fileinfo`, `zip`, `xml`, dan `pdo_sqlite` atau `pdo_mysql`
- Composer 2
- Node.js 20.19+ atau 22.12+ dan npm
- SQLite (bawaan) atau MySQL/MariaDB

## Instalasi dari nol

```bash
composer install
cp .env.example .env                  # Windows: copy .env.example .env
php artisan key:generate
touch database/database.sqlite        # Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Website: `http://localhost:8000`. Operator: `http://localhost:8000/operator/masuk`.

Untuk MySQL, aktifkan baris `DB_*` di `.env` sebelum migrasi. **Memperbarui dari versi sebelumnya:** jalankan `php artisan migrate --force` lalu `npm run build`; migrasi live chat hanya menambah kolom dan tabel. **Database lama:** buat cadangan dulu. Ada migrasi proyek yang menghapus tabel modul Surat.

## Pengaturan `.env`

| Variabel | Kegunaan |
|---|---|
| `APP_URL` | Alamat situs; dipakai tautan email, berbagi, dan gambar unggahan |
| `APP_ENV`, `APP_DEBUG` | `production` dan `false` saat online |
| `APP_TIMEZONE` | `Asia/Makassar` (WITA) |
| `DB_*` | Koneksi database; bawaan SQLite |
| `OPERATOR_EMAIL`, `OPERATOR_PASSWORD` | Akun yang dibuat seeder |
| `OPERATOR_IDLE_MINUTES` | Batas diam sebelum keluar otomatis |
| `MAIL_*` | Wajib diisi agar email lupa kata sandi terkirim. Bawaan `log` |
| `GEMINI_API_KEY`, `GROQ_API_KEY` | Opsional, asisten live chat |

## Data contoh

```bash
php artisan contoh:isi     # berita, agenda, beasiswa, ormawa, prestasi, galeri, bertanda "(contoh)"
php artisan contoh:hapus   # hapus semuanya
```

`contoh:hapus` juga menghapus statistik contoh dan alur pendaftaran yang masih bercentang "data contoh", termasuk alur bawaan `migrate --seed`. Catatan yang tanda "(contoh)"-nya sudah Anda hilangkan tidak dihapus. Jalankan sebelum situs online.

## Akun operator

Seeder membuat akun dari `OPERATOR_EMAIL` dan `OPERATOR_PASSWORD`. Kata sandi yang sudah diganti tidak ditimpa. Cara lain:

```bash
php artisan operator:buat
```

> **Sebelum online:** ganti kata sandi contoh di menu Profil Saya (nilai di `.env.example` diketahui siapa pun yang memegang proyek ini), lalu kosongkan `OPERATOR_PASSWORD`.

## Panduan operator

![Dashboard operator](docs/tangkapan-layar/dashboard-operator.jpg)

| Pekerjaan | Langkah |
|---|---|
| Menambah konten | Pilih menu di bilah kiri, tekan **Tambah**, isi, lalu **Simpan** |
| Melihat sebelum menyimpan | Tekan **Pratinjau** (terbuka di tab baru, belum tersimpan) |
| Menerbitkan atau menyembunyikan | Tombol **Terbitkan**/**Sembunyikan** pada baris, atau centang beberapa baris lalu **Aksi massal** |
| Mengunggah dokumen | Publikasi → Dokumen → Tambah. Biarkan **Tampilkan ke publik** tercentang agar muncul di Beranda (4 terbaru) dan halaman Dokumen |
| Mengganti berkas | Dokumen → **Ubah** → pilih berkas baru → Simpan |
| Mengurutkan | Seret baris; papan ketik: Alt + panah |
| Memulihkan yang terhapus | Website → Sampah (tersimpan 30 hari) |
| Membalas live chat | Komunikasi → Live Chat (lihat [di bawah](#membalas-live-chat)) |
| Membalas aspirasi | Komunikasi → Aspirasi dan Pengaduan |
| Mengganti identitas situs | Website → Pengaturan |

### Membalas live chat

1. Buka **Komunikasi → Live Chat**. Percakapan baru muncul sendiri; jumlah yang belum dibalas terlihat di judul tab.
2. Saring dengan **Belum dibalas**, **Aktif**, atau **Selesai**, atau cari nama, nomor, dan isi pesan. Daftar menampilkan paling banyak 100 percakapan terbaru.
3. Pilih percakapan, tulis balasan, lalu tekan **Kirim balasan** atau Ctrl+Enter. Di ponsel, tombol panah kembali ke daftar.
4. **Sisipkan template balasan** mengisi kotak balasan. Buat, ubah, atau hapus template lewat **Kelola template balasan**.
5. **Tandai selesai** menutup percakapan; bisa dibuka lagi.
6. Suara pesan baru mati secara bawaan; nyalakan lewat **Bunyikan suara pesan baru**.

## Asisten AI (live chat)

Tombol bulat di kanan bawah setiap halaman publik membuka panel chat. Pengunjung memilih **Asisten AI** atau **Operator** di bagian atas panel. Tanpa kunci, asisten tetap menjawab dengan mengutip data website dan chat operator berjalan seperti biasa; dengan kunci, jawaban asisten disusun AI.

- Titik status hijau berarti dalam jam layanan, abu-abu di luar jam layanan. Jamnya diatur di **Website → Pengaturan**.
- Enter mengirim, Shift+Enter baris baru, Esc menutup. Draf tersimpan selama tab terbuka.
- Pesan yang gagal terkirim diberi tanda dan bisa dikirim ulang tanpa menjadi ganda.
- Pembaruan memakai polling (4 detik saat panel terbuka, 20 detik saat tertutup) dan berhenti saat tab tidak aktif. Tidak perlu WebSocket atau layanan tambahan.
- Pengunjung hanya bisa membaca percakapan milik sesinya sendiri.

### Memasang kunci gratis

1. Buka <https://aistudio.google.com/apikey>, masuk dengan akun Google, lalu buat API key.
2. Isi di `.env`: `GEMINI_API_KEY=kunci-anda`
3. Opsional, sebagai cadangan: buat kunci di <https://console.groq.com/keys> dan isi `GROQ_API_KEY=...`
4. Jalankan:

```bash
php artisan config:clear
php artisan ai:cek
```

`ai:cek` menampilkan contoh jawaban atau penyebab gagalnya. Jangan bagikan kunci dan jangan commit `.env`.

### Melatih asisten

Model tidak dilatih ulang. Setiap ditanya, asisten mencari data yang relevan di database lalu menjawab berdasarkan itu:

- layanan, beasiswa, jadwal pendaftaran, alur, ormawa, pejabat, agenda, pengumuman, berita, dokumen (judul dan keterangan, bukan isi berkas), tanya jawab, panduan, sistem informasi, kontak, dan konseling;
- catatan di operator: **Website → Pengaturan → Asisten AI**;
- berkas `resources/ai/pengetahuan.md` (satu paragraf satu topik, baris pertama judul).

Jadi cukup lengkapi data itu. Data contoh dilabeli "DATA CONTOH" di lokal dan tidak dipakai sama sekali bila `APP_ENV=production`.

### Batas dan privasi

- Bawaan: 30 pertanyaan AI per pengunjung dan 500 per hari (`AI_LIMIT_PER_VISITOR`, `AI_LIMIT_PER_DAY`). Selebihnya dijawab tanpa AI.
- Kuota gratis ditentukan penyedia dan bisa berubah. Model bisa diganti lewat `GEMINI_MODEL` dan `GROQ_MODEL`.
- Email dan deretan angka panjang (NIM, NIK, telepon) disamarkan sebelum dikirim, tetapi nama atau cerita pribadi tidak. Paket gratis dapat memakai isi percakapan untuk pengembangan layanan penyedia.
- AI bisa keliru. Jawaban menyertakan tautan halaman sumber, dan pengunjung bisa beralih ke operator.

## Unggah berkas

| Jenis | Format | Batas per berkas |
|---|---|---|
| Dokumen | PDF, Word, Excel, PowerPoint | 10 MB |
| Gambar | JPG, PNG, WebP | 4 MB |
| Pustaka media | gambar dan dokumen | 4 MB |
| Lampiran aspirasi | JPG, PNG, PDF | 4 MB |

PHP bawaan hanya menerima 2 MB. Proyek ini menaikkannya secara otomatis:

| Server | Berkas yang dipakai |
|---|---|
| `php artisan serve` | `php/uploads.ini` (hentikan lalu jalankan ulang server setelah memperbarui proyek) |
| PHP-FPM atau FastCGI | `public/.user.ini` (berlaku setelah beberapa menit) |
| Apache `mod_php` | `public/.htaccess` |

Nginx juga perlu `client_max_body_size 128M;`. Formulir operator menampilkan batas yang benar-benar berlaku; bila masih tertulis 2 MB, ubah `upload_max_filesize` dan `post_max_size` di `php.ini`.

## Tes

```bash
php artisan test
./vendor/bin/pint --test
```

## Deploy

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

- Arahkan web server ke folder `public/`, pakai HTTPS, set `APP_ENV=production` dan `APP_DEBUG=false`.
- Aktifkan kompresi teks (gzip/brotli) dan cache panjang untuk `public/build`. Tanpa kompresi skor performa turun. Apache: aturannya sudah ada di `.htaccess` bila `mod_deflate` aktif.
- Cron tiap menit: `* * * * * php /path/artisan schedule:run` (pembersihan Sampah).
- Bila `QUEUE_CONNECTION=database`, jalankan `php artisan queue:work`.
- `composer install --no-dev` menghapus alat tes; jalankan tes di komputer pengembangan.

## Cadangan dan pemulihan

Unduh dari menu Cadangan Data. Berkas berisi data pribadi; simpan di tempat terbatas. Pemulihan **mengganti** isi tabel:

```bash
php artisan migrate --force
php artisan cadangan:pulihkan /path/cadangan.zip
```

Perintah lain: `php artisan sampah:bersihkan` menghapus permanen isi Sampah yang lebih dari 30 hari.

## Struktur folder

```
app/Operator/          definisi jenis konten operator (kolom, isian, aksi)
app/Http/Controllers/  Public/, Operator/, Auth/
app/Modules/           Prestasi, PKM, Chat (hanya migrasi lama)
app/Support/           menu, pengaturan, statistik, PDF, media, gambar, Sampah
config/                ditmawa.php (menu, halaman), operator.php
php/                   batas unggah untuk php artisan serve
resources/views/       layouts, components, public, operator, auth, errors, pdf, emails
resources/css/         tokens, base, layout, components/, pages/, lingkar, modern, a11y, print
resources/js/          lib, ui/, features/
routes/                public.php, web.php, console.php
tests/                 tes Pest
```

Rincian: [docs/STRUKTUR-PROYEK.md](docs/STRUKTUR-PROYEK.md), [docs/BASIS-DATA.md](docs/BASIS-DATA.md). Riwayat perubahan: [CHANGELOG.md](CHANGELOG.md).

## Desain

Palet ada di `resources/css/tokens.css`. Ubah warna di berkas itu; email, PDF, grafik, dan `manifest.webmanifest` menyimpan salinan nilainya sendiri.

| Nama | Nilai | Nama | Nilai |
|---|---|---|---|
| navy-950 | `#050A4A` | amber | `#F2D200` |
| brand-950 | `#070F5C` | amber-soft | `#FFF8CC` |
| brand-900 | `#0B1680` | amber-ink | `#5C4A00` |
| brand-700 | `#1526B0` | bg | `#F6F7FC` |
| brand-600 | `#2A3FD0` | ink | `#121840` |
| brand-300 | `#8A98EE` | ink-2 | `#454D73` |
| brand-100 | `#DDE1FB` | line | `#E3E6F3` |
| brand-50 | `#F0F2FE` | | |

Perbandingan sekitar 60% terang, 30% biru, 10% emas. Emas tidak dipakai sebagai warna teks di atas putih. Gerak: 150 ms (tombol), 250 ms (menu dan tab), 450 ms (panel), 700 ms (momen utama); hanya `transform` dan `opacity`, dan dimatikan bila pengunjung memilih kurangi animasi. Komponen Blade: `x-badge`, `x-brand`, `x-chart`, `x-empty`, `x-flowchart`, `x-icon`, `x-orbit`, `x-page-head`, `x-sample`, `x-save`, `x-share`.

Tailwind hanya dipakai untuk tema dan preflight; kelas utilitas sengaja tidak diimpor agar tidak bentrok dengan kelas komponen.

## Menambah halaman atau menu

1. Tambah rute di `routes/public.php`, method di controller `Public/`, dan view di `resources/views/public/`.
2. Daftarkan nama rute di `pages` pada `config/ditmawa.php`, lalu pilih di operator, menu Menu Website.
3. Jenis konten operator baru: buat turunan `App\Operator\Resource`, daftarkan di `App\Operator\Registry` dan `App\Support\Navigation`.

## Pemecahan masalah

| Gejala | Tindakan |
|---|---|
| Tampilan tanpa gaya atau lama | `npm run build`, hapus `public/hot` bila ada, muat ulang penuh (Ctrl+F5) |
| "Berkas gagal diunggah" | Lihat [Unggah berkas](#unggah-berkas); jalankan ulang server |
| Dokumen tidak muncul di Beranda | Pastikan **Publik** bernilai Ya; hanya 4 terbaru yang tampil |
| Gambar unggahan tidak tampil | `php artisan storage:link`; samakan `APP_URL` dengan alamat situs |
| Galat 500 setelah mengubah `.env` | `php artisan config:clear` |
| Sesi kedaluwarsa (419) terus | Periksa `APP_URL` dan tabel `sessions` |
| Email atur ulang tidak sampai | Isi `MAIL_*`; dengan `log`, isinya ada di `storage/logs` |
| Akun operator tidak ada | `php artisan operator:buat` |
| Asisten hanya mengutip data, tidak menyusun jawaban | Jalankan `php artisan ai:cek` |
| `ai:cek` menampilkan cURL error 60 (Windows) | Unduh <https://curl.se/ca/cacert.pem>, isi `curl.cainfo` di `php.ini`, jalankan ulang server |
| Formulir Proposal PKM tidak bisa disimpan | Buat Skema PKM dan Periode PKM terlebih dahulu |
