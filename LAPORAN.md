# Laporan penyempurnaan (31 Desember 2026)

## Hasil uji
| Uji | Hasil |
|---|---|
| `php artisan test` | 208 lulus, 0 gagal (198 tes lama tetap lulus tanpa diubah, 10 tes baru) |
| `npm run build` | Berhasil |
| `./vendor/bin/pint --test` | Lulus |
| Skenario chat di Chromium | AI lalu pindah ke operator; chat muncul di operator tanpa muat ulang; lencana pengunjung; gagal saat luring lalu kirim ulang tanpa ganda; pesan sangat panjang; lebih dari 50 percakapan |
| Papan ketik ponsel | Disimulasikan dengan mengecilkan layar; belum di ponsel asli |
| Lebar layar | 320, 360, 390, 430, 768, 820, 1024, 1280, 1366, 1920 px dan 844x390: tanpa gulir mendatar pada halaman yang diperiksa |
| axe (WCAG 2.1 A/AA) | Tanpa temuan pada 17 halaman publik, panel chat, dan 4 halaman operator, desktop dan ponsel |

## Lighthouse
Diukur lokal dengan `php artisan serve`, setelan ponsel, sekali jalan.

| Halaman | Performa | Aksesibilitas | Praktik baik | SEO |
|---|---|---|---|---|
| Beranda, Berita, Prestasi | 99 | 100 | 100 | 100 |
| Layanan, Beasiswa, Agenda, Statistik, Kontak, Profil | 100 | 100 | 100 | 100 |

Halaman publik lain tidak diukur.

## Satu hal yang perlu Anda putuskan
Tes lama `PublicPagesTest` memastikan Beranda **tidak** memuat tombol mengambang "Tanya AI" (`chat-fab`), sedangkan permintaan baru meminta tombol live chat mengambang. Tombol baru dibuat (`.lc-launcher`, berlabel "Buka live chat") dan tes lama dibiarkan. Tes itu lulus karena nama kelasnya berbeda, bukan karena tidak ada tombol. Bila tombol mengambang memang tidak diinginkan, hapus `.lc-launcher`; bila diinginkan, tes tersebut sebaiknya diperbarui.

## Tangkapan layar
`docs/tangkapan-layar/sebelum-sesudah/`. Berkas berawalan `baru-` menampilkan fitur yang sebelumnya belum ada. Isinya memakai data contoh.

## Belum diuji
- **Gemini dan Groq asli**: tidak ada kunci dan jaringan uji memblokirnya. Jalur AI diuji tanpa kunci (jawaban dari data website) dan dengan jawaban tiruan di tes. Setelah mengisi kunci, jalankan `php artisan ai:cek`.
- Safari, Firefox, dan ponsel fisik (termasuk notch dan papan ketik asli). Semua uji memakai Chromium tanpa layar.
- Pembaca layar sungguhan. Yang diperiksa hanya aturan otomatis axe.
- MySQL/MariaDB, termasuk migrasi baru. Diuji di SQLite.
- Email atur ulang kata sandi dengan warna baru tidak dilihat di klien email. PDF hanya dicek pada halaman pertama rekap statistik.
- Server produksi (Apache, Nginx, PHP-FPM) dan beban banyak pengunjung sekaligus.
- Peta tertanam dan layanan luar.

## Batasan yang perlu diketahui
- Target sentuh di bawah 44 px tersisa pada tautan footer (32 px), ringkasan menu sidebar (40 px), serta tombol lihat kata sandi dan tombol Masuk di halaman login. Dibiarkan karena ketiga bagian itu diminta tetap sama.
- Live chat memakai polling, jadi pesan baru muncul setelah beberapa detik, bukan seketika.
- Daftar percakapan operator menampilkan 100 terbaru; yang lebih lama ditemukan lewat pencarian.
- Favorit dan draf tersimpan di peramban masing-masing, tidak di server.
- View Transitions dan animasi guliran hanya di peramban yang mendukung.
- Ada migrasi bawaan proyek yang menghapus tabel Surat. Cadangkan database produksi sebelum `migrate`.
- Kata sandi contoh di `.env.example` harus diganti sebelum online.
