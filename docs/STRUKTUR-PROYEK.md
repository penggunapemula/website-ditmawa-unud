# Struktur Proyek (Modular Monolith)

Satu aplikasi Laravel, dipecah menjadi **modul yang mandiri**. Semua yang dimiliki sebuah modul
(controller, model, view, route, migrasi, CSS, JS) berada dalam satu folder, sehingga modul dapat dibaca,
diubah, atau dihapus tanpa menyentuh bagian lain.

```
app/
├── Enums/                    role & enum lintas modul (UserRole, ReviewStage, ReviewDecision)
├── Http/                     controller & middleware lintas modul (auth, dashboard, profil, laporan, admin)
├── Models/                   model inti (User, profil, fakultas, prodi, pengumuman, log aktivitas)
├── Services/                 layanan lintas modul (DashboardService)
├── Support/                  helper (Navigation, penyimpanan berkas privat, ActivityLogger)
│   └── Simak/                token SSO, identitas, & pembuat akun otomatis dari SIMAK-NG
├── Providers/                AppServiceProvider (konfigurasi umum)
└── Modules/
    ├── Prestasi/
    ├── PKM/
    └── Chat/                 chat + jadwal & logbook bimbingan
        ├── Database/Migrations/   migrasi tabel milik modul
        ├── Enums/  Events/  Listeners/  Notifications/  Models/  Policies/  Services/
        ├── Http/Controllers/  Http/Requests/
        ├── Providers/<Modul>ServiceProvider.php   mendaftarkan view, route, migrasi, policy, event
        ├── Resources/{views,css,js}               tampilan & aset modul (view: `prestasi::…`, `pkm::…`, `chat::…`)
        └── Routes/web.php

resources/
├── css/   base/ (token, reset) · layout/ (shell, auth, public) · components/ · pages/   → satu bundel `app.css`
├── js/    app.js (perilaku global)
└── views/ layouts/ · components/ · dashboard/ · reports/ · admin/ · … (tampilan lintas modul)

routes/   web.php (beranda & login) · core/dashboard.php · core/account.php
config/   kemahasiswaan.php (zona waktu tampilan) · simak.php (integrasi SIMAK-NG)
database/ migrations/ (tabel inti) · factories/ · seeders/
tests/    Feature/ & Unit/ dikelompokkan per modul
```

**Menambah modul baru:** salin pola folder modul yang ada, buat `<Modul>ServiceProvider`, daftarkan di
`bootstrap/providers.php`, impor CSS modul di `resources/css/app.css`, dan daftarkan JS modul di `vite.config.js`.

**Aturan dependensi:** modul boleh memakai `app/Models`, `app/Enums`, dan `app/Support`; inti tidak boleh bergantung
pada detail modul, kecuali `DashboardService` dan `ReportController` yang memang merangkum data antarmodul.

## Sistem desain
`resources/css/base/tokens.css` memuat seluruh token (warna merek merah anggur, aksen oranye SIMAK-NG, token kaca, radius,
bayangan). Efek kaca (*glass*) memakai `backdrop-filter` dengan cadangan permukaan solid bagi perangkat yang tidak
mendukungnya atau yang memilih `prefers-reduced-transparency`. Di ponsel, navigasi berpindah ke tab bar kaca di bawah
dan modal menjadi *bottom sheet*.
