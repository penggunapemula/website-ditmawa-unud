# Audit proyek

## Kondisi awal (diukur sebelum perubahan)
- `npm run build` berhasil.
- `php artisan test`: 54 gagal, 66 lulus.
- `php artisan route:list`: 125 rute.

## Temuan dan perbaikan

| Temuan | Perbaikan |
|---|---|
| Rute, controller, dan view mahasiswa/dosen tidak dapat diakses | Dihapus |
| Menu operator ganda, sebagian halaman CMS tanpa menu | Satu sumber di `app/Support/Navigation.php`, diuji otomatis |
| CSS bertumpuk dan saling menimpa | Diganti struktur token, dasar, tata letak, komponen, halaman |
| Dua daftar sistem informasi (database dan config) | Digabung ke database, 19 tautan disemai |
| Unggah gambar sampai 100 MB | Dibatasi 4 MB |
| `public/hot` ikut terbawa | Dihapus |
| `Achievement`, `PkmSubmission`, `CompetitionRegistration` punya relasi ke kelas yang dibuang | Relasi dibuang |
| Nama animasi `pulse` bentrok dengan bawaan Tailwind sehingga langkah aktif memudar | Diganti `flow-pulse` |
| Isian jebakan anti-spam memicu geser horizontal | Kelas `sr-only` diperbaiki |

## Keputusan desain
Tiga variasi dipertimbangkan: **Orbit** (cincin titik sebagai pintu layanan), **Editorial**, dan **Peta kampus**. Dipilih Orbit karena paling dekat dengan logo dan mengarahkan ke layanan utama; susunan editorial dipakai pada berita. Peta kampus membutuhkan data lokasi resmi yang tidak tersedia.

## Perbedaan dari dokumen permintaan
- Laravel Echo sudah dibuang; live chat memakai polling.
- Profil Direktorat dan Pengaturan memakai satu controller dengan kelompok berbeda.
- Jadwal terbit tersedia untuk berita dan pengumuman, tidak untuk jenis konten lain.
- Skeleton hanya pada filter statistik; halaman lain dirender server sehingga tidak punya jeda muat terpisah.
- Efek pembiasan SVG (opsional) tidak dibuat.

## Pemeriksaan tautan (2026-12-26, lewat alat pengambil halaman, bukan peramban)

| Tautan | Hasil |
|---|---|
| sinmawa (3 alamat), beasiswa, imissu, unud.ac.id, ppid, cdc, simkatmawa, kip-kuliah, pddikti | Terbuka (sebagian dari salinan tersimpan alat) |
| simbelmawa .../pkm/ | Merespons; isi memerlukan JavaScript sehingga tidak dapat dinilai |
| ukt-ku, simak-ng | Mengalihkan ke login IMISSU (wajar) |
| sisakti.unud.ac.id | **Menampilkan halaman bawaan server (ISPConfig), periksa** |
| pkm.unud.ac.id, mbkm.unud.ac.id, alumni.unud.ac.id | **Tidak dapat diambil, periksa di peramban** |
| unud.ac.id/in/unit4-Biro-Kemahasiswaan-.html | **Gagal dibuka, periksa** |

## Yang memerlukan data atau akses dari Anda
- Nama pejabat, struktur, foto, visi, misi, tugas dan fungsi.
- Telepon, email, jam layanan, peta, media sosial, kanal konseling, kontak darurat, Satgas.
- Jadwal dan syarat beasiswa/program; alur resmi (yang ada berlabel "Data contoh").
- Statistik nyata (yang ada berlabel "Data contoh").
- Alamat kampus diisi dari unud.ac.id: Jalan Raya Kampus Unud, Bukit Jimbaran. Pastikan ini alamat kantor Direktorat.
- Server email untuk lupa kata sandi.

## Belum diuji
- Perangkat fisik (ponsel dan tablet asli), Safari, dan Firefox.
- Pembaca layar.
- MySQL/MariaDB (tes dan uji peramban memakai SQLite).
- Pengiriman email lewat server SMTP nyata.
- Migrasi di atas salinan database produksi.
