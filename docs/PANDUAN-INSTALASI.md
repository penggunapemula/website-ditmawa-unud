# Panduan Instalasi & Konfigurasi

## Prasyarat
PHP ≥ 8.2 (ekstensi mbstring, dom, iconv, pdo_mysql, gd), Composer 2, Node.js ≥ 20, MySQL 8 / MariaDB 10.6+.

## 1. Dependensi
```bash
composer install
composer update --lock      # sekali saja, menyelaraskan composer.lock setelah paket PDF/QR dihapus
npm install
```
> `vendor/` dan `node_modules/` tidak disertakan dalam arsip. Folder `node_modules/` lama berasal dari Windows sehingga tidak bisa dipakai lintas sistem operasi.

## 2. Konfigurasi `.env`
Gunakan `.env` Anda yang sudah ada. Opsional:
```ini
APP_LOCALE=id
APP_DISPLAY_TIMEZONE=Asia/Makassar     # zona waktu tampilan (basis data tetap UTC)
APP_DISPLAY_TIMEZONE_LABEL=WITA
```

> Integrasi masuk otomatis dari SIMAK-NG: lihat `docs/INTEGRASI-SIMAK.md`.

## 3. Database
```bash
php artisan migrate
php artisan db:seed --class=PkmSchemeSeeder
php artisan db:seed --class=AnnouncementSeeder
php artisan db:seed --class=UserSeeder      # opsional: akun demo
```
Migrasi `2026_12_18_000001_remove_letter_module_and_staff_roles` menghapus tabel modul Surat, akun role *Petugas Prodi/Dekanat*, dan notifikasi surat lama. Aman dijalankan pada database lama maupun baru. **Cadangkan database sebelum `migrate` pada data produksi.**
Hindari `migrate:fresh` pada database berisi data.

## 4. Aset
```bash
npm run build            # produksi; gunakan `npm run dev` saat pengembangan
php artisan storage:link
```
Berkas prestasi, PKM, dan lampiran chat disimpan di disk privat dan hanya dapat diunduh lewat route ber-otorisasi.

## 5. Akun demo (kata sandi `password`)
| Role | Email |
|---|---|
| Admin | admin@unud.ac.id |
| Dosen | dosen1@unud.ac.id, dosen2@unud.ac.id, dosen3@unud.ac.id |
| Mahasiswa | mahasiswa1@student.unud.ac.id … mahasiswa4@student.unud.ac.id |

Ganti seluruh kata sandi demo sebelum produksi.

## 6. Test
```bash
php vendor/bin/pest
```
Memakai SQLite in-memory (lihat `phpunit.xml`) dan `Storage::fake`.

## 7. Produksi
`php artisan config:cache route:cache view:cache` · `npm run build` · pastikan `storage/` dan `bootstrap/cache/` dapat ditulis.
