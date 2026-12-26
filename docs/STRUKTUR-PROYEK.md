# Struktur proyek

CSS dan JS digabung Vite dari satu entri (`resources/css/app.css`, `resources/js/app.js`). Kolom CSS dan JS menunjukkan berkas yang paling relevan untuk halaman itu; `components/*` dipakai bersama.

| Rute (GET) | Nama | Controller | View | CSS | JS |
|---|---|---|---|---|---|
| `/` | home | Public\ContentController@home | public.home | pages/home, pages/public | ui/ |
| `/admin/pengumuman` | admin.announcements.index | Operator\ResourceController@index | operator.resource.index | pages/operator | ui/, operator |
| `/admin/pengumuman/create` | admin.announcements.create | Operator\ResourceController@create | operator.resource.form | pages/operator | ui/, operator |
| `/admin/pengumuman/{announcement}/edit` | admin.announcements.edit | Operator\ResourceController@edit | operator.resource.form | pages/operator | ui/, operator |
| `/agenda` | public.agenda | Public\ContentController@agenda | public.agenda | pages/public | ui/, calendar |
| `/agenda/{agenda}/kalender.ics` | public.agenda.ics | Public\ContentController@agendaIcs | - | - | - |
| `/alur-pendaftaran` | public.flow | Public\ServiceController@flow | public.flow | pages/public | ui/, flowchart |
| `/aspirasi` | aspirations.create | Public\VisitorController@create | public.aspirations.create | pages/public | ui/ |
| `/aspirasi/lacak` | aspirations.track | Public\VisitorController@track | public.aspirations.track | pages/public | ui/ |
| `/beasiswa` | scholarships.index | Public\ServiceController@scholarships | public.scholarships.index | pages/public | ui/ |
| `/beasiswa/{slug}` | scholarships.show | Public\ServiceController@scholarship | public.scholarships.show | pages/public | ui/ |
| `/berita` | public.news.index | Public\ContentController@news | public.news.index | pages/public | ui/ |
| `/berita/{news}` | public.news.show | Public\ContentController@newsShow | public.news.show | pages/public | ui/ |
| `/cek-berkas` | public.checklist | Public\ServiceController@checklist | public.checklist | pages/public | ui/, guides |
| `/cerita` | stories.index | Public\ContentController@stories | public.stories.index | pages/public | ui/ |
| `/cerita/{slug}` | stories.show | Public\ContentController@story | public.stories.show | pages/public | ui/ |
| `/direktorat/profil` | directorate.profile | Public\ContentController@profile | public.profile | pages/public | ui/ |
| `/direktorat/struktur-organisasi` | directorate.organization | Public\ContentController@organization | public.organization | pages/public | ui/, organization |
| `/direktorat/tentang` | directorate.about | Illuminate\Routing\RedirectController | - | - | - |
| `/direktorat/visi-misi` | directorate.vision | Illuminate\Routing\RedirectController | - | - | - |
| `/dokumen` | public.documents | Public\ContentController@documents | public.documents | pages/public | ui/ |
| `/dokumen/{document}/unduh` | public.documents.download | Public\ContentController@documentDownload | - | - | - |
| `/faq` | public.faq | Public\ContentController@faq | public.faq | pages/public | ui/ |
| `/galeri` | public.gallery | Public\ContentController@gallery | public.gallery | pages/public | ui/, gallery |
| `/kalender-tenggat` | public.calendar | Public\ContentController@calendar | public.calendar | pages/public | ui/ |
| `/kalender-tenggat.ics` | public.calendar.ics | Public\ContentController@calendarIcs | - | - | - |
| `/kebijakan-privasi` | public.privacy | Public\VisitorController@privacy | public.privacy | pages/public | ui/ |
| `/konseling` | public.counseling | Public\ServiceController@counseling | public.counseling | pages/public | ui/ |
| `/kontak` | public.contact | Public\VisitorController@contact | public.contact | pages/public | ui/, chat |
| `/layanan` | public.services | Public\ServiceController@index | public.services | pages/public | ui/, filters |
| `/layanan/ekspor/{format}` | public.programs.export | Public\ServiceController@export | - | - | - |
| `/live-chat/operator` | live-chat.inbox | LiveChatController@inbox | operator.live-chat | pages/operator | ui/, operator |
| `/live-chat/operator/percakapan` | live-chat.operator.chats | LiveChatController@operatorChats | - | - | - |
| `/live-chat/operator/{chat}/pesan` | live-chat.operator.messages | LiveChatController@operatorMessages | - | - | - |
| `/live-chat/pesan` | live-chat.messages | LiveChatController@messages | - | - | - |
| `/luring` | offline | Public\VisitorController@offline | public.offline | pages/public | ui/ |
| `/operator/aspirasi` | operator.aspirations.index | Operator\ToolsController@aspirations | operator.aspirations.index | pages/operator | ui/, operator |
| `/operator/aspirasi/{aspiration}` | operator.aspirations.show | Operator\ToolsController@aspiration | operator.aspirations.show | pages/operator | ui/, operator |
| `/operator/aspirasi/{aspiration}/lampiran` | operator.aspirations.attachment | Operator\ToolsController@attachment | - | - | - |
| `/operator/atur-ulang/{token}` | password.reset | Auth\AuthController@reset | auth.reset-password | pages/auth | ui/, operator |
| `/operator/berita` | operator.news.index | Operator\ResourceController@index | operator.resource.index | pages/operator | ui/, operator |
| `/operator/berita/tambah` | operator.news.create | Operator\ResourceController@create | operator.resource.form | pages/operator | ui/, operator |
| `/operator/berita/{news}/ubah` | operator.news.edit | Operator\ResourceController@edit | operator.resource.form | pages/operator | ui/, operator |
| `/operator/cadangan` | operator.backup.index | Operator\BackupController@index | operator.backup | pages/operator | ui/, operator |
| `/operator/cms/{section}` | operator.cms.section | Operator\ResourceController@index | operator.resource.index | pages/operator | ui/, operator, tree, operator |
| `/operator/cms/{section}/tambah` | operator.cms.create | Operator\ResourceController@create | operator.resource.form | pages/operator | ui/, operator, tree, operator |
| `/operator/cms/{section}/{id}/ubah` | operator.cms.edit | Operator\ResourceController@edit | operator.resource.form | pages/operator | ui/, operator, tree, operator |
| `/operator/dashboard` | operator.dashboard | Operator\DashboardController | operator.dashboard | pages/operator | ui/, operator |
| `/operator/impor/{section}` | operator.import.form | Operator\ImportController@form | operator.import | pages/operator | ui/, operator |
| `/operator/impor/{section}/templat` | operator.import.template | Operator\ImportController@template | - | - | - |
| `/operator/jadwal` | operator.schedule.index | Operator\ResourceController@index | operator.resource.index | pages/operator | ui/, operator |
| `/operator/laporan` | operator.reports.index | Operator\ReportController@index | operator.reports | pages/operator | ui/, operator |
| `/operator/laporan/pdf` | operator.reports.export | Operator\ReportController@export | - | - | - |
| `/operator/log` | operator.logs | Operator\ToolsController@logs | operator.logs | pages/operator | ui/, operator |
| `/operator/lupa-sandi` | password.request | Auth\AuthController@forgot | auth.forgot-password | pages/auth | ui/, operator |
| `/operator/masuk` | operator.login | Auth\AuthController@show | auth.operator-login | pages/auth | ui/, operator |
| `/operator/media` | operator.media.index | Operator\ToolsController@media | operator.media | pages/operator | ui/, operator |
| `/operator/pengaturan` | operator.settings | Operator\SettingsController@edit | operator.settings | pages/operator | ui/, operator |
| `/operator/profil` | operator.account | Operator\ToolsController@account | operator.account | pages/operator | ui/, operator |
| `/operator/profil-direktorat` | operator.profile-direktorat | Operator\SettingsController@edit | operator.settings | pages/operator | ui/, operator |
| `/operator/sampah` | operator.trash.index | Operator\ToolsController@trash | operator.trash | pages/operator | ui/, operator |
| `/ormawa` | organizations.index | Public\ServiceController@organizations | public.organizations.index | pages/public | ui/ |
| `/ormawa/{slug}` | organizations.show | Public\ServiceController@organization | public.organizations.show | pages/public | ui/ |
| `/panduan-mahasiswa-baru` | public.guide | Public\ServiceController@guide | public.guide | pages/public | ui/, guides |
| `/pencari-layanan` | public.finder | Public\ServiceController@finder | public.finder | pages/public | ui/, filters |
| `/pencarian` | public.search | Public\ContentController@search | public.search | pages/public | ui/ |
| `/pengingat` | public.saved | Public\VisitorController@saved | public.saved | pages/public | ui/, saved |
| `/pengumuman` | public.announcements | Public\ContentController@announcements | public.announcements.index | pages/public | ui/ |
| `/pengumuman/{announcement}` | public.announcements.show | Public\ContentController@announcementShow | public.announcements.show | pages/public | ui/ |
| `/pkm-publik` | pkm.public.index | PKM\Http\Controllers\PublicPkmController@index | public.pkm | pages/public | ui/ |
| `/pkm/admin` | pkm.admin.index | PKM\Http\Controllers\PkmAdminController@index | operator.pkm.index | pages/operator | ui/, operator |
| `/pkm/admin/periode` | pkm.admin.period.index | Operator\ResourceController@index | operator.resource.index | pages/operator | ui/, operator |
| `/pkm/admin/skema` | pkm.admin.scheme.index | Operator\ResourceController@index | operator.resource.index | pages/operator | ui/, operator |
| `/pkm/admin/tambah` | pkm.admin.create | PKM\Http\Controllers\PkmAdminController@create | operator.pkm.form | pages/operator | ui/, operator |
| `/pkm/admin/{submission}` | pkm.admin.show | PKM\Http\Controllers\PkmAdminController@show | operator.pkm.show | pages/operator | ui/, operator |
| `/pkm/admin/{submission}/ubah` | pkm.admin.edit | PKM\Http\Controllers\PkmAdminController@edit | operator.pkm.form | pages/operator | ui/, operator |
| `/pkm/monitoring` | pkm.monitoring.index | PKM\Http\Controllers\PkmAdminController@monitoring | operator.pkm.monitoring | pages/operator | ui/ |
| `/prestasi-publik` | prestasi.public.index | Prestasi\Http\Controllers\PublicAchievementController@index | public.achievements.index | pages/public | ui/, filters, gallery |
| `/prestasi-publik/{achievement}` | prestasi.public.show | Prestasi\Http\Controllers\PublicAchievementController@show | public.achievements.show | pages/public | ui/, filters, gallery |
| `/prestasi/admin` | prestasi.admin.index | Operator\ResourceController@index | operator.resource.index | pages/operator | ui/, operator |
| `/prestasi/admin/{id}` | prestasi.admin.show | Operator\ResourceController@edit | operator.resource.form | pages/operator | ui/, operator |
| `/ruang-mahasiswa` | - | Illuminate\Routing\RedirectController | - | - | - |
| `/sistem-informasi` | public.systems | Public\ServiceController@systems | public.systems | pages/public | ui/ |
| `/sitemap.xml` | sitemap | Public\ContentController@sitemap | public.sitemap | pages/public | ui/ |
| `/statistik` | statistics | Public\StatisticsController@index | public.statistics | pages/public | ui/, charts, filters |
| `/statistik/csv` | statistics.csv | Public\StatisticsController@csv | - | - | - |
| `/statistik/pdf` | statistics.pdf | Public\StatisticsController@pdf | - | - | - |
| `/statistik/pratinjau` | statistics.preview | Public\StatisticsController@preview | pdf.preview | pages/public | ui/, charts, filters |

Rute pengubah data: `php artisan route:list`.

## Konten operator

Daftar dan formulir semua jenis konten memakai `ResourceController`, `ResourceRequest`, dan `resources/views/operator/resource/`. Definisinya:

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
