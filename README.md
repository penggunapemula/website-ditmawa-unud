# Website Direktorat Kemahasiswaan, Universitas Udayana

Website resmi layanan kemahasiswaan: informasi publik tanpa login dan satu area operator untuk mengelola seluruh isinya.

**Teknologi:** Laravel 12, PHP 8.2+, Blade, Tailwind CSS 4, Vite 7, dompdf, Pest 3. JavaScript murni tanpa pustaka antarmuka.

## Pengguna

| Pengguna | Akses |
|---|---|
| Pengunjung | Semua halaman publik, live chat, aspirasi. Tanpa akun |
| Operator | Login di `/operator/masuk`, mengelola seluruh isi website |

Tidak ada pendaftaran akun, akun mahasiswa, atau akun dosen.

## Fitur

- **Publik:** beranda, profil dan struktur organisasi, katalog layanan (ekspor CSV/PDF), beasiswa, PKM, Ormawa dan UKM, alur pendaftaran interaktif, konseling, berita, pengumuman, agenda, kalender tenggat (.ics), panduan mahasiswa baru, galeri, dokumen, tanya jawab, prestasi, cerita mahasiswa, statistik (PDF/CSV), direktori sistem informasi, kontak, aspirasi bertiket, pencarian, pencari layanan, pengingat di perangkat, PWA dengan halaman luring.
- **Operator:** dashboard, pengelolaan semua konten (aksi massal, pratinjau, jadwal terbit untuk berita dan pengumuman, seret untuk mengurutkan), impor Excel/CSV, pustaka media, live chat, aspirasi, log aktivitas, Sampah 30 hari, cadangan data, pengaturan, profil akun, lupa kata sandi, keluar otomatis.

## Persyaratan

- PHP 8.2+ dengan ekstensi `gd`, `mbstring`, `pdo_sqlite` atau `pdo_mysql`, `zip`, `xml`
- Composer 2, Node.js 20.19+ atau 22.12+, npm
- SQLite (bawaan) atau MySQL/MariaDB

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # hanya untuk SQLite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

## Data contoh

```bash
php artisan contoh:isi     # berita, agenda, beasiswa, ormawa, prestasi, galeri, dan lain-lain, bertanda "(contoh)"
php artisan contoh:hapus   # hapus semuanya
```

`contoh:hapus` juga menghapus statistik contoh dan alur pendaftaran yang masih bercentang "data contoh", termasuk alur bawaan dari `migrate --seed`. Catatan yang judulnya sudah Anda ubah (tanda "(contoh)" dihilangkan) tidak dihapus. Jalankan `contoh:hapus` sebelum situs online.

## Desain "Lingkar Udayana"

Cincin titik bersimetri empat, navy dan emas, kaca pada lapisan mengambang. Gerak diatur di `resources/css/lingkar.css`, `resources/js/features/lingkar.js`, dan `konstelasi.js`. Semua gerak berhenti bila pengunjung memilih kurangi animasi, dan konten tetap tampil tanpa JavaScript.

Website: `http://localhost:8000`. Operator: `http://localhost:8000/operator/masuk`.

Untuk MySQL, aktifkan baris `DB_*` di `.env` sebelum migrasi. **Database lama:** buat cadangan dulu, lalu jalankan `php artisan migrate --seed`. Migrasi baru hanya menambah; akun demo lama dinonaktifkan, tidak dihapus. Jika Menu Website lama tidak menunjuk ke halaman bawaan, isinya dipindahkan ke Sampah dan diganti susunan baru.

## Akun operator

Seeder membuat akun dari `OPERATOR_EMAIL` dan `OPERATOR_PASSWORD` di `.env`. Kata sandi yang sudah diganti tidak ditimpa. Cara lain:

```bash
php artisan operator:buat
```

> **Sebelum online:** ganti kata sandi contoh di menu Profil Saya (nilai di `.env.example` diketahui siapa pun yang memegang proyek ini), lalu kosongkan `OPERATOR_PASSWORD`.

## Pengaturan `.env`

| Variabel | Kegunaan |
|---|---|
| `APP_URL` | Alamat situs; dipakai tautan email dan berbagi |
| `APP_TIMEZONE` | `Asia/Makassar` (WITA) |
| `OPERATOR_IDLE_MINUTES` | Batas diam sebelum keluar otomatis |
| `MAIL_*` | Wajib diisi agar email lupa kata sandi terkirim. Bawaan `log` |
| `ANTHROPIC_API_KEY` | Opsional, asisten live chat |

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
- Aktifkan kompresi teks (gzip/brotli) dan cache panjang untuk `public/build`.
- Cron, tiap menit: `* * * * * php /path/artisan schedule:run` (pembersihan Sampah).
- Bila `QUEUE_CONNECTION=database`, jalankan `php artisan queue:work`.

## Cadangan dan pemulihan

Unduh dari menu Cadangan Data. Berkas berisi data pribadi; simpan di tempat terbatas. Pemulihan **mengganti** isi tabel:

```bash
php artisan migrate --force
php artisan cadangan:pulihkan /path/cadangan.zip
```

Perintah lain: `php artisan sampah:bersihkan`.

## Struktur folder

```
app/Operator/          definisi 20 jenis konten operator (kolom, isian, aksi)
app/Http/Controllers/  Public/, Operator/, Auth/
app/Modules/           Prestasi, PKM, Chat (hanya migrasi lama)
app/Support/           menu, pengaturan, statistik, PDF, media, Sampah
config/ditmawa.php     menu bawaan, daftar halaman, kategori
resources/views/       layouts, components, public, operator, auth, pdf, emails
resources/css/         tokens, base, layout, components/, pages/, lingkar, a11y, print
resources/js/          lib, ui/, features/
```

Peta halaman lengkap: [docs/STRUKTUR-PROYEK.md](docs/STRUKTUR-PROYEK.md). Temuan audit: [docs/AUDIT.md](docs/AUDIT.md).

## Palet dan komponen

Token ada di `resources/css/tokens.css`: biru `#0C1C38`, `#132A4F`, `#27498B`, `#3A5FA8`, `#7195D9`, navy `#06143D`, emas `#F2C200`. Emas tidak dipakai sebagai warna teks di atas putih. Resep Liquid Glass hanya ada di `components/glass.css`.

Komponen Blade: `x-badge`, `x-brand`, `x-chart`, `x-empty`, `x-flowchart`, `x-icon`, `x-orbit`, `x-page-head`, `x-sample`, `x-save`, `x-share`.

Tailwind hanya dipakai untuk tema dan preflight. Kelas utilitas sengaja tidak diimpor agar tidak bentrok dengan kelas komponen (`.ring`, `.table`). Untuk memakai utilitas, impor `tailwindcss/utilities.css` dan periksa bentrokan itu.

## Menambah halaman atau menu

1. Tambah rute di `routes/public.php`, method di controller `Public/`, dan view di `resources/views/public/`.
2. Daftarkan nama rute di `pages` pada `config/ditmawa.php`, lalu pilih di operator, menu Menu Website.
3. Jenis konten operator baru: buat kelas turunan `App\Operator\Resource`, daftarkan di `App\Operator\Registry` dan `App\Support\Navigation`.

## Pemecahan masalah

| Gejala | Tindakan |
|---|---|
| Tampilan tanpa gaya | `npm run build`, hapus `public/hot` bila ada |
| Gambar unggahan tidak tampil | `php artisan storage:link` |
| Galat 500 setelah mengubah `.env` | `php artisan config:clear` |
| Sesi kedaluwarsa (419) terus | Periksa `APP_URL` dan tabel `sessions` |
| Email atur ulang tidak sampai | Isi `MAIL_*`; dengan `log`, isinya ada di `storage/logs` |
| Akun operator tidak ada | `php artisan operator:buat` |
| Tampilan lama setelah pembaruan | Muat ulang penuh (service worker) |
