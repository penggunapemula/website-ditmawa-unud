# Website Direktorat Kemahasiswaan Universitas Udayana

Repositori ini berisi website Direktorat Kemahasiswaan Universitas Udayana. Pengunjung dapat melihat informasi dan layanan kemahasiswaan tanpa perlu login. Pengelolaan konten website dilakukan melalui halaman operator.

**Teknologi yang digunakan:** Laravel 12, PHP 8.2+, Blade, Tailwind CSS 4, Vite 7, dompdf, dan Pest 3. Antarmuka menggunakan JavaScript tanpa framework UI tambahan.

| Tampilan desktop | Tampilan ponsel |
|---|---|
| ![Beranda desktop](docs/tangkapan-layar/beranda-desktop.jpg) | ![Beranda ponsel](docs/tangkapan-layar/beranda-ponsel.jpg) |

## Daftar isi

- [Pengguna](#pengguna)
- [Fitur](#fitur)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Pengaturan .env](#pengaturan-env)
- [Data contoh](#data-contoh)
- [Akun operator](#akun-operator)
- [Panduan operator](#panduan-operator)
- [Asisten AI dan live chat](#asisten-ai-dan-live-chat)
- [Unggah berkas](#unggah-berkas)
- [Menjalankan tes](#menjalankan-tes)
- [Deploy](#deploy)
- [Cadangan dan pemulihan](#cadangan-dan-pemulihan)
- [Struktur folder](#struktur-folder)
- [Pengaturan desain](#pengaturan-desain)
- [Menambah halaman atau menu](#menambah-halaman-atau-menu)
- [Pemecahan masalah](#pemecahan-masalah)

## Pengguna

Website ini memiliki dua jenis pengguna:

| Pengguna | Hak akses |
|---|---|
| Pengunjung | Membuka halaman publik, menggunakan live chat, dan mengirim aspirasi tanpa akun. |
| Operator | Login melalui `/operator/masuk` untuk mengelola konten dan pengaturan website. |

Saat ini tidak tersedia pendaftaran akun maupun akun khusus mahasiswa dan dosen.

## Fitur

### Halaman publik

Pengunjung dapat mengakses beranda, profil dan struktur organisasi, layanan kemahasiswaan, beasiswa, PKM, Ormawa dan UKM, alur pendaftaran, konseling, berita, pengumuman, agenda, kalender tenggat dalam format `.ics`, panduan mahasiswa baru, galeri, dokumen, tanya jawab, prestasi, cerita mahasiswa, statistik, direktori sistem informasi, dan kontak.

Website juga menyediakan beberapa fungsi tambahan, seperti pencarian, pencari layanan, pengingat di perangkat, pengiriman aspirasi dengan nomor tiket, serta ekspor data layanan dan statistik ke CSV atau PDF.

### Interaksi di halaman publik

- Pencarian menampilkan saran saat pengguna mengetik.
- Tenggat pendaftaran dilengkapi hitung mundur.
- Bagan organisasi dapat dibuka dan dilipat untuk melihat informasi lebih lanjut.
- Layanan dapat difilter, dengan kata yang sesuai ditandai pada hasil.
- Pengguna dapat menyimpan layanan dan sistem informasi ke daftar favorit.
- Informasi persyaratan beasiswa dapat dibuka tanpa berpindah halaman.
- Prestasi dan galeri memiliki filter tanpa perlu memuat ulang halaman.
- Alur pendaftaran dapat digeser, dan posisi terakhirnya disimpan.
- Tanggal pada agenda dapat dipilih untuk menyaring daftar kegiatan.
- Dokumen dapat dilihat melalui pratinjau PDF, dibagikan, atau disimpan.
- Live chat dapat digunakan untuk menghubungi asisten AI atau operator.
- Tersedia tombol kembali ke atas dengan indikator kemajuan membaca.
- Pada layar ponsel, filter ditampilkan sebagai panel bawah dan tabel disesuaikan menjadi kartu.
- Animasi hanya dijalankan pada peramban yang mendukungnya. Animasi juga mengikuti pengaturan reduce motion dari perangkat pengguna.

### Halaman operator

Operator dapat menggunakan dashboard untuk mengelola konten website, termasuk melakukan perubahan secara massal, mengubah status langsung dari daftar, melihat pratinjau, menjadwalkan publikasi berita dan pengumuman, serta mengatur urutan konten dengan drag-and-drop.

Fitur operator lainnya meliputi impor Excel atau CSV, pustaka media, pengelolaan live chat dan template balasan, pengelolaan aspirasi, log aktivitas, Sampah dengan masa penyimpanan 30 hari, cadangan data, pengaturan website, pengelolaan profil, lupa kata sandi, dan keluar otomatis saat tidak aktif.

## Persyaratan

Pastikan perangkat pengembangan sudah memiliki:

- PHP 8.2 atau lebih baru, dengan ekstensi `gd`, `mbstring`, `fileinfo`, `zip`, `xml`, serta `pdo_sqlite` atau `pdo_mysql`.
- Composer 2.
- Node.js 20.19+ atau 22.12+, beserta npm.
- SQLite atau MySQL/MariaDB.

## Instalasi

Jalankan perintah berikut dari direktori proyek.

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

Website dapat dibuka melalui `http://localhost:8000`. Halaman login operator tersedia di `http://localhost:8000/operator/masuk`.

Secara bawaan, proyek menggunakan SQLite. Untuk menggunakan MySQL, sesuaikan variabel `DB_*` di `.env` sebelum menjalankan migrasi.

**Saat memperbarui proyek dari versi sebelumnya**, jalankan:

```bash
php artisan migrate --force
npm run build
```

Migrasi live chat menambahkan tabel dan kolom yang diperlukan. Sebelum memperbarui database lama, buat cadangan terlebih dahulu. Perlu diperhatikan bahwa terdapat migrasi proyek yang menghapus tabel pada modul Surat.

## Pengaturan `.env`

Beberapa variabel yang perlu diperhatikan:

| Variabel | Keterangan |
|---|---|
| `APP_URL` | Alamat website. Digunakan untuk tautan email, fitur berbagi, dan URL gambar unggahan. |
| `APP_ENV`, `APP_DEBUG` | Untuk server produksi, gunakan `production` dan `false`. |
| `APP_TIMEZONE` | Zona waktu website. Gunakan `Asia/Makassar` untuk WITA. |
| `DB_*` | Pengaturan koneksi database. Konfigurasi awal menggunakan SQLite. |
| `OPERATOR_EMAIL`, `OPERATOR_PASSWORD` | Email dan kata sandi awal akun operator yang dibuat oleh seeder. |
| `OPERATOR_IDLE_MINUTES` | Batas waktu tidak aktif sebelum operator dikeluarkan dari sesi. |
| `MAIL_*` | Konfigurasi email untuk fitur lupa kata sandi. Nilai bawaan menggunakan `log`. |
| `GEMINI_API_KEY`, `GROQ_API_KEY` | API key opsional untuk asisten AI pada live chat. |

## Data contoh

Untuk memasukkan data contoh ke database lokal, jalankan:

```bash
php artisan contoh:isi
```

Perintah tersebut menambahkan contoh berita, agenda, beasiswa, Ormawa, prestasi, dan galeri. Data yang dimasukkan diberi tanda `(contoh)`.

Untuk menghapus data contoh, jalankan:

```bash
php artisan contoh:hapus
```

Perintah penghapusan juga menghapus statistik contoh dan alur pendaftaran yang masih ditandai sebagai data contoh. Ini termasuk alur bawaan dari `migrate --seed`. Data yang tanda `(contoh)`-nya sudah dihapus secara manual tidak ikut dihapus.

Jalankan perintah penghapusan sebelum website digunakan secara resmi agar data contoh tidak ikut tampil.

## Akun operator

Akun operator awal dibuat oleh seeder berdasarkan nilai `OPERATOR_EMAIL` dan `OPERATOR_PASSWORD` di `.env`. Kata sandi yang sudah pernah diganti tidak akan ditimpa oleh seeder.

Akun operator juga dapat dibuat melalui perintah:

```bash
php artisan operator:buat
```

Sebelum website dipublikasikan, ganti kata sandi awal melalui menu **Profil Saya**. Nilai yang tercantum di `.env.example` dapat diketahui oleh siapa pun yang memiliki salinan proyek. Setelah akun dibuat, kosongkan nilai `OPERATOR_PASSWORD` di konfigurasi produksi.

## Panduan operator

![Dashboard operator](docs/tangkapan-layar/dashboard-operator.jpg)

| Kebutuhan | Cara melakukannya |
|---|---|
| Menambahkan konten | Pilih menu pada bilah samping, klik **Tambah**, isi formulir, lalu klik **Simpan**. |
| Melihat pratinjau | Klik **Pratinjau**. Halaman akan terbuka di tab baru dan perubahan belum disimpan. |
| Menerbitkan atau menyembunyikan konten | Gunakan tombol **Terbitkan** atau **Sembunyikan** pada baris konten. Untuk beberapa konten sekaligus, gunakan **Aksi massal**. |
| Mengunggah dokumen | Buka **Publikasi → Dokumen → Tambah**. Aktifkan **Tampilkan ke publik** agar dokumen muncul di halaman Dokumen dan empat dokumen terbaru di Beranda. |
| Mengganti dokumen | Buka menu Dokumen, pilih **Ubah**, unggah berkas pengganti, lalu simpan. |
| Mengubah urutan konten | Seret baris ke posisi yang diinginkan. Pengurutan juga dapat dilakukan dengan papan ketik menggunakan Alt + panah. |
| Memulihkan konten yang dihapus | Buka **Website → Sampah**. Konten disimpan di sana selama 30 hari. |
| Membalas live chat | Buka **Komunikasi → Live Chat**. Petunjuk lengkap tersedia pada bagian [Membalas live chat](#membalas-live-chat). |
| Menanggapi aspirasi | Buka **Komunikasi → Aspirasi dan Pengaduan**. |
| Mengubah identitas website | Buka **Website → Pengaturan**. |

### Membalas live chat

1. Buka **Komunikasi → Live Chat**. Percakapan baru akan muncul di daftar. Jumlah percakapan yang belum dibalas ditampilkan pada judul tab.
2. Gunakan filter **Belum dibalas**, **Aktif**, atau **Selesai**. Operator juga dapat mencari percakapan berdasarkan nama, nomor, atau isi pesan. Daftar menampilkan hingga 100 percakapan terbaru.
3. Pilih percakapan, tulis balasan, lalu klik **Kirim balasan**. Operator juga dapat menggunakan Ctrl + Enter. Pada ponsel, gunakan tombol panah untuk kembali ke daftar percakapan.
4. Tombol **Sisipkan template balasan** dapat digunakan untuk mengisi pesan dengan template yang tersedia. Template dapat dikelola melalui **Kelola template balasan**.
5. Klik **Tandai selesai** untuk menutup percakapan. Percakapan yang sudah selesai masih dapat dibuka kembali.
6. Suara notifikasi pesan baru tidak aktif secara bawaan. Aktifkan melalui **Bunyikan suara pesan baru** bila diperlukan.

## Asisten AI dan live chat

Tombol chat berada di bagian kanan bawah halaman publik. Saat membuka chat, pengunjung dapat memilih untuk berbicara dengan **Asisten AI** atau **Operator**.

Jika API key belum diatur, asisten tetap dapat memberikan jawaban berdasarkan informasi yang tersedia di website. Live chat dengan operator tetap dapat digunakan. Jika API key sudah diisi, jawaban asisten akan dibuat menggunakan layanan AI.

Beberapa hal terkait live chat:

- Indikator hijau menunjukkan bahwa chat sedang berada dalam jam layanan. Indikator abu-abu berarti di luar jam layanan. Pengaturan jam layanan tersedia di **Website → Pengaturan**.
- Tekan Enter untuk mengirim pesan, Shift + Enter untuk membuat baris baru, dan Esc untuk menutup panel chat.
- Draf pesan disimpan selama tab masih terbuka.
- Pesan yang gagal dikirim dapat dikirim ulang. Sistem mencegah pesan yang sama tersimpan dua kali.
- Percakapan diperbarui menggunakan polling setiap 4 detik saat panel terbuka dan setiap 20 detik saat panel tertutup. Polling berhenti ketika tab tidak aktif.
- Fitur ini tidak memerlukan WebSocket atau layanan tambahan.
- Pengunjung hanya dapat melihat percakapan dari sesi miliknya sendiri.

### Mengatur API key

1. Buat API key Gemini melalui <https://aistudio.google.com/apikey>.
2. Tambahkan key tersebut ke `.env`:

   ```env
   GEMINI_API_KEY=kunci-anda
   ```

3. Sebagai penyedia cadangan, API key Groq dapat dibuat melalui <https://console.groq.com/keys>, lalu diisi pada variabel `GROQ_API_KEY`.
4. Setelah mengubah `.env`, jalankan:

   ```bash
   php artisan config:clear
   php artisan ai:cek
   ```

Perintah `ai:cek` akan menampilkan contoh jawaban atau informasi jika pemeriksaan gagal. Jangan membagikan API key dan jangan memasukkan berkas `.env` ke Git.

### Sumber informasi asisten

Asisten tidak menjalani pelatihan ulang. Setiap kali menerima pertanyaan, sistem mencari informasi yang sesuai dari database dan sumber pengetahuan proyek, lalu menggunakannya untuk menyusun jawaban.

Sumber informasi yang digunakan meliputi:

- Data layanan, beasiswa, jadwal pendaftaran, alur, Ormawa, pejabat, agenda, pengumuman, berita, dokumen (judul dan keterangan, bukan isi berkas), tanya jawab, panduan, sistem informasi, kontak, dan konseling.
- Catatan tambahan yang diatur melalui **Website → Pengaturan → Asisten AI**.
- Berkas `resources/ai/pengetahuan.md`. Gunakan satu paragraf untuk satu topik dan letakkan judul topik pada baris pertama.

Untuk memperbarui informasi yang digunakan asisten, cukup perbarui sumber-sumber tersebut. Data contoh ditandai sebagai `DATA CONTOH` pada lingkungan lokal dan tidak digunakan saat `APP_ENV=production`.

### Batas penggunaan dan privasi

- Batas bawaan adalah 30 pertanyaan AI per pengunjung dan 500 pertanyaan per hari. Nilainya dapat diubah melalui `AI_LIMIT_PER_VISITOR` dan `AI_LIMIT_PER_DAY`.
- Jika batas tercapai, chat tetap dapat memberikan jawaban tanpa menggunakan AI.
- Kuota layanan gratis mengikuti kebijakan penyedia dan dapat berubah. Model dapat diatur melalui `GEMINI_MODEL` dan `GROQ_MODEL`.
- Alamat email dan rangkaian angka panjang seperti NIM, NIK, serta nomor telepon disamarkan sebelum dikirim ke penyedia AI. Nama dan cerita pribadi tidak otomatis disamarkan.
- Pada paket gratis, isi percakapan dapat digunakan oleh penyedia untuk pengembangan layanan.
- Jawaban AI mungkin tidak selalu tepat. Tautan halaman sumber disertakan pada jawaban, dan pengunjung dapat menghubungi operator untuk mendapatkan bantuan.

## Unggah berkas

Batas ukuran berkas yang digunakan aplikasi:

| Jenis berkas | Format | Batas ukuran |
|---|---|---:|
| Dokumen | PDF, Word, Excel, PowerPoint | 10 MB |
| Gambar | JPG, PNG, WebP | 4 MB |
| Pustaka media | Gambar dan dokumen | 4 MB |
| Lampiran aspirasi | JPG, PNG, PDF | 4 MB |

Konfigurasi PHP biasanya membatasi unggahan hingga 2 MB. Proyek ini menyediakan pengaturan tambahan sesuai jenis server yang digunakan.

| Server | Berkas konfigurasi |
|---|---|
| `php artisan serve` | `php/uploads.ini`. Setelah memperbarui proyek, hentikan lalu jalankan kembali server. |
| PHP-FPM atau FastCGI | `public/.user.ini`. Perubahan dapat memerlukan waktu beberapa menit untuk diterapkan. |
| Apache `mod_php` | `public/.htaccess`. |

Untuk Nginx, tambahkan `client_max_body_size 128M;` pada konfigurasi server. Formulir operator menampilkan batas unggah yang sedang berlaku. Jika batas yang tampil masih 2 MB, periksa nilai `upload_max_filesize` dan `post_max_size` pada `php.ini`.

## Menjalankan tes

Untuk menjalankan seluruh tes dan memeriksa format kode, gunakan:

```bash
php artisan test
./vendor/bin/pint --test
```

## Deploy

Jalankan perintah berikut pada server produksi:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

Hal-hal yang perlu diperiksa sebelum website digunakan:

- Arahkan document root web server ke direktori `public/`.
- Aktifkan HTTPS, lalu atur `APP_ENV=production` dan `APP_DEBUG=false`.
- Aktifkan kompresi gzip atau Brotli dan cache untuk berkas di `public/build`. Pada Apache, aturan kompresi sudah tersedia di `.htaccess` jika `mod_deflate` aktif.
- Tambahkan cron untuk menjalankan scheduler setiap menit:

  ```cron
  * * * * * php /path/artisan schedule:run
  ```

  Scheduler digunakan, antara lain, untuk membersihkan Sampah.
- Jika menggunakan `QUEUE_CONNECTION=database`, jalankan worker dengan `php artisan queue:work`.
- Jalankan tes di lingkungan pengembangan sebelum deploy. Instalasi dengan `composer install --no-dev` tidak menyertakan perangkat tes.

## Cadangan dan pemulihan

Cadangan database dapat diunduh melalui menu **Cadangan Data** pada halaman operator. Berkas cadangan dapat berisi data pribadi, jadi simpan di lokasi yang aksesnya dibatasi.

Untuk memulihkan cadangan, jalankan migrasi terlebih dahulu, kemudian jalankan perintah berikut:

```bash
php artisan migrate --force
php artisan cadangan:pulihkan /path/cadangan.zip
```

Proses pemulihan akan mengganti isi tabel dengan data dari berkas cadangan.

Untuk menghapus permanen data Sampah yang sudah melewati 30 hari, jalankan:

```bash
php artisan sampah:bersihkan
```

## Struktur folder

```text
app/Operator/          Definisi jenis konten operator (kolom, isian, aksi)
app/Http/Controllers/  Controller Public/, Operator/, dan Auth/
app/Modules/           Modul Prestasi, PKM, dan Chat (termasuk migrasi lama)
app/Support/           Menu, pengaturan, statistik, PDF, media, gambar, dan Sampah
config/                ditmawa.php (menu dan halaman), operator.php
php/                   Konfigurasi batas unggah untuk php artisan serve
resources/views/       Layout, komponen, halaman public, operator, auth, errors, PDF, dan email
resources/css/         Tokens, base, layout, components, pages, lingkar, modern, a11y, dan print
resources/js/          Library, UI, dan fitur JavaScript
routes/                public.php, web.php, dan console.php
tests/                 Tes Pest
```

Dokumentasi tambahan tersedia di [docs/STRUKTUR-PROYEK.md](docs/STRUKTUR-PROYEK.md) dan [docs/BASIS-DATA.md](docs/BASIS-DATA.md). Catatan perubahan versi dapat dilihat di [CHANGELOG.md](CHANGELOG.md).

## Pengaturan desain

Palet warna utama website disimpan di `resources/css/tokens.css`. Ubah nilai warna melalui berkas tersebut. Perlu diperhatikan bahwa email, PDF, grafik, dan `manifest.webmanifest` memiliki salinan nilai warna masing-masing.

| Nama | Nilai | Nama | Nilai |
|---|---|---|---|
| `navy-950` | `#050A4A` | `amber` | `#F2D200` |
| `brand-950` | `#070F5C` | `amber-soft` | `#FFF8CC` |
| `brand-900` | `#0B1680` | `amber-ink` | `#5C4A00` |
| `brand-700` | `#1526B0` | `bg` | `#F6F7FC` |
| `brand-600` | `#2A3FD0` | `ink` | `#121840` |
| `brand-300` | `#8A98EE` | `ink-2` | `#454D73` |
| `brand-100` | `#DDE1FB` | `line` | `#E3E6F3` |
| `brand-50` | `#F0F2FE` | | |

Komposisi warna yang digunakan kira-kira 60% warna terang, 30% biru, dan 10% emas. Warna emas tidak digunakan sebagai teks di atas latar putih.

Durasi transisi yang digunakan adalah 150 ms untuk tombol, 250 ms untuk menu dan tab, 450 ms untuk panel, serta 700 ms untuk elemen utama. Animasi dibatasi pada `transform` dan `opacity`, serta mengikuti pengaturan reduce motion dari perangkat.

Komponen Blade yang tersedia antara lain `x-badge`, `x-brand`, `x-chart`, `x-empty`, `x-flowchart`, `x-icon`, `x-orbit`, `x-page-head`, `x-sample`, `x-save`, dan `x-share`.

Tailwind digunakan untuk tema dan preflight. Kelas utilitas Tailwind tidak diimpor agar tidak bertabrakan dengan kelas CSS komponen yang digunakan proyek.

## Menambah halaman atau menu

Untuk menambahkan halaman publik:

1. Tambahkan rute pada `routes/public.php`.
2. Buat method yang diperlukan pada controller di `Public/`.
3. Buat tampilan pada `resources/views/public/`.
4. Daftarkan nama rute pada bagian `pages` di `config/ditmawa.php`.
5. Atur halaman tersebut melalui menu **Menu Website** di halaman operator.

Untuk menambahkan jenis konten yang dapat dikelola operator, buat turunan dari `App\Operator\Resource`, kemudian daftarkan pada `App\Operator\Registry` dan `App\Support\Navigation`.

## Pemecahan masalah

| Masalah | Yang bisa diperiksa |
|---|---|
| Tampilan tidak memiliki gaya atau tidak terbarui | Jalankan `npm run build`, hapus `public/hot` jika ada, lalu muat ulang halaman dengan Ctrl + F5. |
| Berkas gagal diunggah | Periksa konfigurasi pada bagian [Unggah berkas](#unggah-berkas), lalu jalankan ulang server jika diperlukan. |
| Dokumen tidak muncul di Beranda | Pastikan opsi **Publik** bernilai Ya. Beranda hanya menampilkan empat dokumen terbaru. |
| Gambar unggahan tidak tampil | Jalankan `php artisan storage:link` dan pastikan `APP_URL` sesuai dengan alamat website. |
| Muncul error 500 setelah mengubah `.env` | Jalankan `php artisan config:clear`. |
| Sesi sering kedaluwarsa dengan error 419 | Periksa `APP_URL` dan pastikan tabel `sessions` tersedia. |
| Email pengaturan ulang kata sandi tidak diterima | Periksa konfigurasi `MAIL_*`. Jika menggunakan driver `log`, isi email dapat dilihat di `storage/logs`. |
| Akun operator belum tersedia | Jalankan `php artisan operator:buat`. |
| Asisten hanya mengambil kutipan data dan tidak menyusun jawaban AI | Jalankan `php artisan ai:cek` dan periksa konfigurasi API key. |
| `ai:cek` menampilkan cURL error 60 di Windows | Unduh sertifikat dari <https://curl.se/ca/cacert.pem>, atur `curl.cainfo` di `php.ini`, lalu jalankan ulang server. |
| Formulir Proposal PKM tidak dapat disimpan | Buat Skema PKM dan Periode PKM terlebih dahulu. |
