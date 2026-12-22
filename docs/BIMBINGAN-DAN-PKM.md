# Bimbingan, Jadwal & Pemilihan Dosen PKM

## 1. Bimbingan hanya dengan dosen
Aturan ada di `App\Modules\Chat\Services\ChatContactResolver` dan berlaku untuk chat maupun jadwal bimbingan:

| Dari → Ke | Boleh? |
|---|---|
| Mahasiswa → dosen **pembimbingnya** (PKM atau prestasi) | Ya |
| Mahasiswa → dosen lain / admin / mahasiswa lain | **Tidak** |
| Admin → mahasiswa | **Tidak** (informasi umum lewat *Pengumuman*) |
| Admin ↔ dosen | Ya |

Mahasiswa hanya dapat memulai percakapan bertipe **Bimbingan**. Form chat mahasiswa hanya menampilkan dosen pembimbing; bila belum punya pembimbing, tampil penjelasan dan tautan untuk membuat tim PKM. Pembatasan juga diterapkan di server (`ConversationService`, `CreateConversationRequest`), bukan hanya di tampilan. Percakapan lama dengan admin tetap tersimpan dan dapat dibaca, tetapi percakapan baru tidak dapat dibuat.

## 2. Jadwal & Logbook Bimbingan (baru)
Menu **Jadwal Bimbingan** (mahasiswa dan dosen), route `/bimbingan`.

1. **Mahasiswa mengajukan**: pilih dosen pembimbing, (opsional) tim PKM terkait, topik, agenda, bentuk (tatap muka/daring), lokasi/tautan, dan usulan waktu (harus di masa depan).
2. **Dosen menanggapi**: *Terima* (boleh mengganti jadwal/lokasi + catatan) atau *Tolak* (alasan wajib).
3. **Dosen mencatat hasil**: setelah sesi terjadwal, dosen mengisi *hasil bimbingan* dan *tindak lanjut*; sesi pindah ke **Logbook** mahasiswa.
4. **Pembatalan**: mahasiswa atau dosen dapat membatalkan sesi yang masih terbuka.

Setiap langkah memakai transaksi + penguncian baris, memvalidasi status (tidak bisa menerima dua kali atau menyelesaikan sesi yang belum terjadwal), mengirim notifikasi ke pihak lain, dan tercatat di Riwayat Aktivitas. Hanya dosen pada sesi tersebut yang dapat memutuskan; admin tidak memiliki akses.

## 3. Dosen pembimbing PKM sesuai skema & fakultas
Saat membuat tim PKM, daftar dosen **otomatis mengikuti skema** yang dipilih (PKM-K, GFT, KC, RE, PM, PI, AI, RSH, VGK, dst.). Dosen yang muncul harus memenuhi **ketiganya**:
- berstatus aktif dan berperan Dosen,
- berada di **fakultas yang sama** dengan ketua tim,
- ditetapkan Admin **menangani skema tersebut**.

Aturan ini divalidasi ulang di server (`StorePkmTeamRequest` + `SupervisorEligibility`), sehingga dosen di luar daftar ditolak walau permintaan dimanipulasi.

**Mengatur skema dosen (Admin)**: menu *Pengguna & Hak Akses* → ubah akun Dosen → bagian *Skema PKM yang dibimbing* (centang skema) dan isi *Bidang keahlian* (tampil pada kartu dosen di form tim). Tabel: `lecturer_pkm_schemes`; kolom baru `lecturer_profiles.expertise`.

> Nama resmi skema gagasan tertulis adalah **PKM-GFT**. Seeder mengganti kode lama `PKM-GFK` menjadi `PKM-GFT` (relasi data tetap utuh) dan menambah `PKM-VGK`.

## 4. Desain
Mengikuti gaya SIMAK-NG/iMISSU UNUD: header merah anggur berpola segitiga, sidebar slate dengan item aktif merah penuh, latar abu-abu muda, kartu beraksen atas, kartu aksi berwarna (hijau/kuning/biru/merah), banner informasi, tabel berkepala abu-abu. Seluruh warna berasal dari token di `resources/css/base/tokens.css` (`--brand-*`, `--navy-*`), sehingga tema dapat diubah dari satu berkas.
