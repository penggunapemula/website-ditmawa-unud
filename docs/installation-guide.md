# Panduan Instalasi

Prasyarat: PHP ≥ 8.2 (ekstensi mbstring, xml, pdo_mysql, fileinfo), Composer, Node ≥ 20, MySQL 8.

```bash
# 1. Proyek Laravel 12 baru (pilih: tanpa starter kit, Pest, MySQL)
composer create-project laravel/laravel sistem-kemahasiswaan
# 2. Terapkan overlay ini (menimpa bootstrap/app.php, bootstrap/providers.php, routes/web.php, User model, UserFactory,
#    resources/css/app.css, resources/js/app.js, vite.config.js, tests/TestCase.php)
bash scripts/install.sh /path/ke/sistem-kemahasiswaan
cd /path/ke/sistem-kemahasiswaan
# 3. Konfigurasi .env: tempel isi .env.example.append lalu atur DB_*
php artisan key:generate
# Alternatif untuk XAMPP: impor database/db_kemahasiswaan.sql melalui phpMyAdmin.
# File SQL membuat database db_kemahasiswaan beserta seluruh tabel dan migration record.
php artisan migrate --seed
# 4. Frontend
npm install laravel-echo pusher-js   # untuk real-time (opsional namun diimpor dinamis)
npm install && npm run build         # atau: npm run dev
# 5. Jalankan
php artisan serve
```

Akun demo (kata sandi `password`): `admin@unud.ac.id`, `dosen1@unud.ac.id`, `dosen2@unud.ac.id`, `mahasiswa1..4@student.unud.ac.id`. **Ganti sebelum produksi.**

## Real-time chat (Laravel Reverb)
```bash
php artisan install:broadcasting      # pilih Reverb; JANGAN menimpa routes/channels.php dan bootstrap/app.php
# .env: BROADCAST_CONNECTION=reverb + isi REVERB_* (lihat .env.example.append)
php artisan reverb:start
```
Tanpa Reverb (`BROADCAST_CONNECTION=log`) chat otomatis memakai **polling** tiap 5 detik. `MessageSent` memakai `ShouldBroadcastNow`, jadi tidak butuh queue worker.

## Pengujian
```bash
php artisan test            # Pest, SQLite in-memory (default phpunit.xml Laravel 12), Vite dinonaktifkan di TestCase
```

## Catatan produksi
Atur `APP_ENV=production`, `php artisan config:cache route:cache view:cache`, pastikan `storage/` writable dan **tidak** menjalankan `storage:link` untuk folder `private`.
