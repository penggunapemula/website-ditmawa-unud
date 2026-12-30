# Catatan perubahan

## 2026-12-30 (pembaruan kedua)

### Ditambahkan
- Asisten AI di live chat (Google Gemini, cadangan Groq) yang menjawab dari data website, dengan tautan sumber. Tanpa kunci atau saat AI gangguan tetap menjawab dengan mengutip data.
- Tab **Asisten AI** di Pengaturan dan perintah `php artisan ai:cek`.
- Tombol **Tanya AI**, pertanyaan contoh, tanda sedang mengetik, tombol Hubungi operator.
- Tombol kembali ke atas dengan penanda kemajuan baca; kilau pada tombol utama.

### Diperbaiki
- Galat 500 bila parameter alamat berbentuk larik (misalnya `/berita?q[]=a`), di 18 halaman publik dan operator.
- Galat 500 pada pratinjau konten bila isian berbentuk larik.
- Alur pendaftaran pada jawaban chat tampil sebagai langkah bernomor.
- Jawaban asisten di kotak masuk operator kini dibedakan dari pesan pengunjung.

### Diubah
- Asisten lama berbayar (`ANTHROPIC_API_KEY`) diganti layanan berpaket gratis.
- Migrasi baru: kolom `sources` pada `live_chat_messages`.

## 2026-12-30

### Diperbaiki
- Unggah berkas di atas 2 MB gagal (batas bawaan PHP). Batas dinaikkan lewat `php/uploads.ini`, `public/.user.ini`, dan `.htaccess`.
- Dokumen Word, Excel, atau PowerPoint yang isinya terbaca sebagai ZIP atau OLE biasa ditolak.
- Pratinjau pada formulir ubah gagal (galat 405), dan berkas yang baru dipilih tidak bisa dilihat.
- Dokumen yang diunggah tidak tampil di Beranda.
- Kotak centang di daftar dan formulir operator tidak sejajar.
- Saran pencarian belum tersambung (rute dan skrip), serta kegagalan `HomeNeedsTest` dan `SearchSuggestTest`.

### Ditambahkan
- Beranda: saran pencarian langsung, "Mulai dari kebutuhan Anda", "Dokumen terbaru", bilah progres tur layanan.
- Pratinjau PDF di halaman publik dan operator; ubah status dari daftar operator.
- Filter panel bawah di ponsel, chip status beasiswa, penyaringan agenda lewat tanggal dan tombol "Hari ini", geser alur, bagikan.
- Tipografi fluid, container queries, susunan bento, animasi guliran, View Transitions, gambar `srcset`.
- Tes unggah dokumen dan jenis berkas.

### Dihapus
- Berkas yang tidak direferensikan: modul Surat, sisa modul Chat (migrasi dipertahankan), controller, model, view, CSS, JS, dan gambar ganda.
- `database/db_kemahasiswaan.sql` (dump lama berisi hash kata sandi contoh), `scripts/install.sh` (merujuk berkas yang tidak ada), dan dokumen lama di `docs/` tentang fitur yang sudah tidak ada.
- Tes untuk fitur yang sudah dihapus, termasuk `TahapanTest`.
