# Laporan akhir (30 Desember 2026)

## Hasil uji
| Uji | Hasil |
|---|---|
| `php artisan test` | 197 lulus, 0 gagal (awal proyek ini: 96 gagal, 175 lulus) |
| `npm run build` | Berhasil |
| Unggah lewat peramban | PDF 9 MB, PDF kecil, DOCX, DOC, XLSX, XLS, PPTX, PPT: tersimpan, tampil di Beranda, bisa diunduh |
| Operator | Tambah, ubah, hapus di menu konten; unggah media, simpan pengaturan dan profil, cadangan, pulihkan dari Sampah |
| Klik dan sentuh | Saran cari, filter, modal, akordeon, agenda, alur, grafik, lembar filter ponsel |
| Aksesibilitas (axe, WCAG A/AA) | Bersih pada halaman publik dan beberapa halaman operator |
| Tanpa JavaScript | Cari, filter, dan tautan beranda tetap ada |
| Lebar layar | 320x640, 568x320, 768x1024, 1024x768, 1920x1080, serta 390 dan 1440 |

## Lighthouse
Beranda (98) dan Berita (99 performa, lainnya 100) diukur ulang setelah asisten AI ditambahkan; halaman lain dari pengukuran sebelumnya.

Diukur lokal, setelan ponsel, sekali jalan, lewat perantara yang menambah kompresi gzip.

| Halaman | Performa | Aksesibilitas | Praktik baik | SEO |
|---|---|---|---|---|
| Beranda | 98 | 100 | 100 | 100 |
| Prestasi, Berita, Beasiswa, Agenda, Statistik, Layanan, Dokumen | 100 | 100 | 100 | 100 |

Halaman publik lain tidak diukur ulang pada putaran ini. Tanpa kompresi (`php artisan serve` langsung), skor Beranda dan Prestasi pernah 89 dan 86.

## Asisten AI
Diuji dengan jawaban tiruan untuk Gemini dan Groq, serta lewat peramban tanpa kunci. **Sambungan ke Gemini atau Groq yang asli belum diuji** karena tidak ada kunci dan jaringan uji memblokirnya. Setelah mengisi kunci, jalankan `php artisan ai:cek`.

## Belum diuji
- Safari, Firefox, dan ponsel fisik. Semua uji memakai Chrome tanpa layar.
- Windows, Apache, PHP-FPM, Nginx: aturan batas unggah untuk server ini belum dicoba.
- MySQL/MariaDB, pengiriman email, pembaca layar, impor berkas Excel/CSV sampai tersimpan.
- Peta tertanam di halaman Kontak dan layanan luar (jaringan uji memblokirnya).

## Batasan yang perlu diketahui
- Tautan di footer setinggi 32 px dan ringkasan menu sidebar 40 px, di bawah target sentuh 44 px. Dibiarkan karena footer dan sidebar diminta tetap sama.
- View Transitions dan animasi guliran hanya di peramban yang mendukung.
- Pratinjau isi hanya untuk PDF; berkas Office diunduh.
- Ada migrasi bawaan proyek yang menghapus tabel Surat. Cadangkan database produksi sebelum `migrate`.
- Kata sandi contoh di `.env.example` harus diganti sebelum online.
