# Laporan akhir

## Hasil uji
- `php artisan test`: 165 lulus, 0 gagal (awalnya 107 gagal). Sebagian penurunan berasal dari penghapusan tes fitur yang sudah tidak ada; lihat CHANGELOG.
- Lebar 360 sampai 1920 px: 216 kunjungan, tanpa luapan mendatar, tabrakan bilah atas, atau galat konsol. Yang diperiksa 22 halaman publik dan 5 halaman operator, bukan semua halaman.
- Hero tidak bertabrakan pada enam ukuran layar, diperiksa di beberapa saat selama animasi.
- Tanpa JavaScript dan dengan "kurangi animasi": beranda tetap terbaca.
- Pemasangan bersih dari ZIP (composer install, npm ci, build, migrate, tes) berhasil, dan penyisiran lebar diulang dalam keadaan tanpa data contoh: 0 masalah.

## Lighthouse (angka asli, sekali jalan, server `php artisan serve` lokal)
| Halaman | Perangkat | Performa | Aksesibilitas | Praktik baik | SEO |
|---|---|---|---|---|---|
| Beranda | ponsel | 91 | 100 | 100 | 100 |
| Beranda | desktop | 100 | 100 | 100 | 100 |
| Alur pendaftaran | ponsel | 91 | 99 | 100 | 100 |
| Alur pendaftaran | desktop | 100 | 99 | 100 | 100 |
| Prestasi | ponsel | 93 | 100 | 100 | 100 |
| Prestasi | desktop | 100 | 100 | 100 | 100 |
| Masuk operator | ponsel | 94 | 100 | 100 | 66 |
| Masuk operator | desktop | 100 | 100 | 100 | 66 |

SEO halaman masuk 66 karena sengaja `noindex`. Skor bisa berbeda beberapa poin antar pengukuran, jadi angka 91 tipis di atas target. Halaman lain belum diukur.

## Belum diuji
- Safari, Firefox, dan ponsel fisik. Semua uji memakai Chromium tanpa layar.
- MySQL/MariaDB, email, pembaca layar, ekspor PDF/CSV secara visual, server Apache (aturan `.htaccess` baru belum dicoba).

## Batasan yang perlu diketahui
- "Liquid Glass" dibuat dengan blur CSS dan pantulan cahaya, bukan pembiasan asli seperti iOS 26.
- GSAP tidak dipakai; semua gerak memakai CSS, canvas, dan JavaScript kecil.
- Perpindahan halaman (View Transitions) dan lipatan halus menu operator hanya di peramban yang mendukung; selain itu langsung berpindah.
- Foto hero memakai satu-satunya foto kampus di proyek (rektorat). Gambar lain adalah ilustrasi contoh, bukan foto.
- Tur layanan tidak menempel pada layar setinggi kurang dari 600 px; panel tampil berurutan.
- Setelah seret untuk mengurutkan, angka di kolom "Urutan" baru berubah setelah halaman dimuat ulang.
- Ada migrasi bawaan proyek yang menghapus tabel Surat. Cadangkan database produksi sebelum `migrate`.
- `contoh:hapus` juga menghapus alur pendaftaran bertanda contoh, termasuk bawaan seeder.
- Dokumen di `docs/` yang tersisa belum diperbarui. Panduan instalasi lama dihapus karena memuat akun demo yang sudah tidak ada; gunakan README.
