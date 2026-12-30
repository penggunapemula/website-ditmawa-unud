# Struktur proyek

## Controller

- `app/Http/Controllers/Auth/AuthController.php`
- `app/Http/Controllers/Controller.php`
- `app/Http/Controllers/LiveChatController.php`
- `app/Http/Controllers/Operator/BackupController.php`
- `app/Http/Controllers/Operator/DashboardController.php`
- `app/Http/Controllers/Operator/ImportController.php`
- `app/Http/Controllers/Operator/ReportController.php`
- `app/Http/Controllers/Operator/ResourceController.php`
- `app/Http/Controllers/Operator/SettingsController.php`
- `app/Http/Controllers/Operator/ToolsController.php`
- `app/Http/Controllers/Public/ContentController.php`
- `app/Http/Controllers/Public/ServiceController.php`
- `app/Http/Controllers/Public/StatisticsController.php`
- `app/Http/Controllers/Public/VisitorController.php`

## Konten operator

- `app/Operator/Resources/AgendaResource.php`
- `app/Operator/Resources/AlurResource.php`
- `app/Operator/Resources/BannerResource.php`
- `app/Operator/Resources/BeasiswaResource.php`
- `app/Operator/Resources/BeritaResource.php`
- `app/Operator/Resources/CeritaResource.php`
- `app/Operator/Resources/DokumenResource.php`
- `app/Operator/Resources/FaqResource.php`
- `app/Operator/Resources/GaleriResource.php`
- `app/Operator/Resources/JadwalResource.php`
- `app/Operator/Resources/LayananResource.php`
- `app/Operator/Resources/MenuResource.php`
- `app/Operator/Resources/OrganisasiResource.php`
- `app/Operator/Resources/OrmawaResource.php`
- `app/Operator/Resources/PanduanResource.php`
- `app/Operator/Resources/PengumumanResource.php`
- `app/Operator/Resources/PeriodeResource.php`
- `app/Operator/Resources/PrestasiResource.php`
- `app/Operator/Resources/SistemResource.php`
- `app/Operator/Resources/SkemaResource.php`

## Halaman publik

| Alamat | Nama rute |
|---|---|
| `/` | home |
| `/agenda` | public.agenda |
| `/agenda/{agenda}/kalender.ics` | public.agenda.ics |
| `/alur-pendaftaran` | public.flow |
| `/berita` | public.news.index |
| `/berita/{news}` | public.news.show |
| `/cek-berkas` | public.checklist |
| `/dokumen` | public.documents |
| `/dokumen/{document}/unduh` | public.documents.download |
| `/faq` | public.faq |
| `/galeri` | public.gallery |
| `/kalender-tenggat` | public.calendar |
| `/kalender-tenggat.ics` | public.calendar.ics |
| `/kebijakan-privasi` | public.privacy |
| `/konseling` | public.counseling |
| `/kontak` | public.contact |
| `/layanan` | public.services |
| `/layanan/ekspor/{format}` | public.programs.export |
| `/panduan-mahasiswa-baru` | public.guide |
| `/pencari-layanan` | public.finder |
| `/pencarian` | public.search |
| `/pencarian/saran` | public.search.suggest |
| `/pengingat` | public.saved |
| `/pengumuman` | public.announcements |
| `/pengumuman/{announcement}` | public.announcements.show |
| `/sistem-informasi` | public.systems |
