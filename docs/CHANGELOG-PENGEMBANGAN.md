# Catatan Pengembangan

Ringkasan hasil pengembangan di atas source code asli (tanpa membuat project baru).

## Temuan audit awal (sudah ditangani)

| Temuan | Tindakan |
|---|---|
| `ChatContactResolver` memakai `match` tanpa `default`: role baru akan memicu `UnhandledMatchError` | Ditambah cabang `default` (petugas hanya dapat menghubungi admin) |
| `public/hot` tertinggal di ZIP → CSS/JS tidak termuat tanpa `npm run dev` | Dihapus, sudah ada di `.gitignore` |
| Dua `vendor/` tidak lengkap (satu tanpa Pest, satu tanpa Mockery/Faker) dan `node_modules` dari Windows | Tidak disertakan; jalankan `composer install` & `npm install` |
| Pest dipakai test tetapi tidak ada di `composer.json` | Ditambahkan ke `require-dev` |
| Login tanpa pembatasan percobaan | Ditambah rate limiter (5 percobaan/menit per email+IP) |
| Route notifikasi berupa closure (menghalangi `route:cache`) | Dipindah ke `NotificationController` |
| Folder sampah bernama `{Enums,Models,...}` dan folder view `{admin,dosen,...}` (sisa brace-expansion gagal) serta berkas `*.bak` | Dibersihkan |
| Seluruh view lama hanya 1–37 baris dengan gaya minimal | Didesain ulang dengan design system |

## Pengembangan tahap 2
- **Tampilan** mengikuti SIMAK-NG/iMISSU UNUD (header merah berpola, sidebar slate, kartu aksi berwarna, banner info), tetap satu design system berbasis token.
- **Bimbingan hanya mahasiswa ↔ dosen pembimbing** (resolver, request, ConversationService, UI).
- **Dosen PKM disaring per skema & fakultas** + pengaturan skema/keahlian dosen oleh Admin.
- **Jadwal & Logbook Bimbingan** (modul baru), terhubung ke dashboard, notifikasi, dan menu.
- Bug yang ditemukan lewat uji browser dan sudah diperbaiki: `id` ganda pada komponen `x-select`/`x-field` (membuat skrip pemfilter dosen tidak berjalan) dan aset Vite baru yang belum terdaftar.

## Struktur folder baru (ringkas)

```
app/Modules/Surat/{Controllers/{Mahasiswa,Dosen,Prodi,Dekanat,Admin},Models,Requests,Services(+Signing),Policies,Events,Listeners,Notifications,Enums,Exceptions}
app/Services/DashboardService.php   app/Support/{Navigation,ActivityLogger,Qr/QrImage}.php
resources/css/{app.css,base/{tokens,components,layout}.css,pages/*.css}   resources/js/{app.js,pages/*.js}
resources/views/modules/surat/{mahasiswa,dosen,prodi,dekanat,admin,staff,partials,pdf,verification}
routes/modules/{surat,core}.php   config/surat.php   lang/id/
```

## Migration baru (aditif)

`2026_12_01_000001` staff_profiles · `000002` letter_templates · `000003` letter_types + letter_workflows · `000004` signatory_assignments · `000005` letter_submissions · `000006` letter_documents, letter_approvals, letter_signatures, letter_status_histories, document_verification_tokens · `000007` announcements, activity_logs

## Hasil pengujian

- `php vendor/bin/pest`: **83 test lulus** (42 test lama + 41 baru: alur surat, HTTP end-to-end, IDOR/pembatasan wilayah, validasi form dinamis, verifikasi & deteksi manipulasi, pencarian ber-otorisasi, rate limit login, penyapu halaman GET, kelayakan dosen PKM per skema & fakultas, bimbingan hanya dengan dosen, jadwal & logbook bimbingan, pengaman pendaftaran aset Vite). Beberapa test lama Chat/PKM diperbarui karena aturannya sengaja berubah.
- `npm run build` (Vite 7): berhasil; 28 entry (CSS per halaman & JS per halaman).
- Uji browser (Chromium headless): dashboard mahasiswa/petugas, form dinamis, detail+timeline, halaman tanda tangan + dialog konfirmasi, verifikasi publik, tampilan mobile 390px. Dua bug visual yang ditemukan (modal tidak di tengah, warna avatar) sudah diperbaiki.
- Kode QR diverifikasi dengan decoder OpenCV; PDF dibaca ulang dengan poppler.

## Belum dapat diuji di lingkungan pengembangan
- **MySQL**: pengujian memakai SQLite; migration ditulis netral (tanpa SQL khusus), tetapi jalankan `php artisan migrate` di staging MySQL terlebih dahulu.
- **Tampilan PDF di dalam iframe**: Chromium headless tidak memiliki penampil PDF; di browser biasa pratinjau tampil, dan endpoint PDF sudah diuji.
- **Font Plus Jakarta Sans** dimuat dari Google Fonts; tanpa internet, tampilan memakai font sistem.
- `composer install` dengan paket baru tidak dapat dijalankan di sandbox (Packagist tidak terjangkau); paket diuji dengan memasang rilis yang sama dari GitHub.

## Fitur yang memerlukan integrasi eksternal

- **TTE tersertifikasi (PSrE)**: butuh kerja sama, kredensial, dan API resmi (titik integrasi sudah disiapkan).
- **Chat real-time via WebSocket**: Reverb tetap opsional (butuh `VITE_REVERB_APP_KEY`, laravel-echo, pusher-js); polling menjadi fallback — tidak diubah.
- **Email/WhatsApp**: notifikasi saat ini hanya dalam aplikasi (database).

## Daftar file (dibanding ZIP awal)

### Dihapus (6)

- `bootstrap/cache/packages.php`
- `bootstrap/cache/services.php`
- `composer.lock`
- `resources/css/modules/chat.css` — diganti `resources/css/pages/`
- `resources/css/modules/pkm.css` — diganti `resources/css/pages/`
- `resources/css/modules/prestasi.css` — diganti `resources/css/pages/`

### Diubah (74)

**(root)**
- `.env.example`
- `composer.json`
- `vite.config.js`

**app**
- `app/Enums/UserRole.php`
- `app/Http/Controllers/Auth/AuthController.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Models/LecturerProfile.php`
- `app/Models/User.php`
- `app/Modules/Chat/Requests/CreateConversationRequest.php`
- `app/Modules/Chat/Services/ChatContactResolver.php`
- `app/Modules/PKM/Controllers/Mahasiswa/PkmTeamController.php`
- `app/Modules/PKM/Models/PkmScheme.php`
- `app/Modules/PKM/Requests/StorePkmTeamRequest.php`
- `app/Providers/ModuleServiceProvider.php`

**config**
- `config/app.php`

**database**
- `database/factories/UserFactory.php`
- `database/seeders/DatabaseSeeder.php`
- `database/seeders/PkmSchemeSeeder.php`
- `database/seeders/UserSeeder.php`

**resources**
- `resources/css/app.css`
- `resources/js/app.js`
- `resources/js/modules/pkm.js`
- `resources/views/auth/login.blade.php`
- `resources/views/components/alert.blade.php`
- `resources/views/components/breadcrumb.blade.php`
- `resources/views/components/chat-bubble.blade.php`
- `resources/views/components/chat-conversation-list.blade.php`
- `resources/views/components/chat-input.blade.php`
- `resources/views/components/data-table.blade.php`
- `resources/views/components/field.blade.php`
- `resources/views/components/modal.blade.php`
- `resources/views/components/notification-dropdown.blade.php`
- `resources/views/components/pagination.blade.php`
- `resources/views/components/select.blade.php`
- `resources/views/components/sidebar.blade.php`
- `resources/views/components/status-badge.blade.php`
- `resources/views/components/topbar.blade.php`
- `resources/views/components/user-dropdown.blade.php`
- `resources/views/dashboard/admin/index.blade.php`
- `resources/views/dashboard/dosen/index.blade.php`
- `resources/views/dashboard/mahasiswa/index.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/auth.blade.php`
- `resources/views/layouts/public.blade.php`
- `resources/views/modules/chat/create.blade.php`
- `resources/views/modules/chat/index.blade.php`
- `resources/views/modules/chat/show.blade.php`
- `resources/views/modules/pkm/admin/index.blade.php`
- `resources/views/modules/pkm/admin/periods.blade.php`
- `resources/views/modules/pkm/admin/schemes.blade.php`
- `resources/views/modules/pkm/admin/show.blade.php`
- `resources/views/modules/pkm/dosen/index.blade.php`
- `resources/views/modules/pkm/mahasiswa/index.blade.php`
- `resources/views/modules/pkm/mahasiswa/submission-form.blade.php`
- `resources/views/modules/pkm/mahasiswa/submission-show.blade.php`
- `resources/views/modules/pkm/mahasiswa/team-create.blade.php`
- `resources/views/modules/pkm/mahasiswa/team-show.blade.php`
- `resources/views/modules/pkm/partials/detail.blade.php`
- `resources/views/modules/pkm/public/index.blade.php`
- `resources/views/modules/prestasi/admin/index.blade.php`
- `resources/views/modules/prestasi/dosen/index.blade.php`
- `resources/views/modules/prestasi/mahasiswa/_form.blade.php`
- `resources/views/modules/prestasi/mahasiswa/index.blade.php`
- `resources/views/modules/prestasi/mahasiswa/show.blade.php`
- `resources/views/modules/prestasi/partials/detail.blade.php`
- `resources/views/modules/prestasi/public/index.blade.php`
- `resources/views/modules/prestasi/public/show.blade.php`
- `resources/views/welcome-public.blade.php`

**routes**
- `routes/modules/chat.php`
- `routes/modules/dashboard.php`
- `routes/web.php`

**tests**
- `tests/Feature/Chat/ConversationAccessTest.php`
- `tests/Feature/PKM/PkmSubmissionTest.php`
- `tests/Unit/Chat/ChatContactResolverTest.php`

### Baru (170)

**app**
- `app/Enums/GuidanceStatus.php`
- `app/Http/Controllers/ActivityController.php`
- `app/Http/Controllers/Admin/AnnouncementController.php`
- `app/Http/Controllers/Admin/UserController.php`
- `app/Http/Controllers/DocumentCenterController.php`
- `app/Http/Controllers/GlobalSearchController.php`
- `app/Http/Controllers/NotificationController.php`
- `app/Http/Controllers/ProfileController.php`
- `app/Http/Controllers/ReportController.php`
- `app/Models/ActivityLog.php`
- `app/Models/Announcement.php`
- `app/Models/StaffProfile.php`
- `app/Modules/Chat/Controllers/GuidanceController.php`
- `app/Modules/Chat/Models/GuidanceSession.php`
- `app/Modules/Chat/Notifications/GuidanceNotification.php`
- `app/Modules/Chat/Policies/GuidanceSessionPolicy.php`
- `app/Modules/Chat/Requests/GuidanceRequest.php`
- `app/Modules/Chat/Services/GuidanceService.php`
- `app/Modules/PKM/Services/SupervisorEligibility.php`
- `app/Modules/Surat/Controllers/Admin/LetterController.php`
- `app/Modules/Surat/Controllers/Admin/LetterTemplateController.php`
- `app/Modules/Surat/Controllers/Admin/LetterTypeController.php`
- `app/Modules/Surat/Controllers/Admin/SignatoryController.php`
- `app/Modules/Surat/Controllers/Dekanat/LetterController.php`
- `app/Modules/Surat/Controllers/Dosen/LetterController.php`
- `app/Modules/Surat/Controllers/LetterDocumentController.php`
- `app/Modules/Surat/Controllers/Mahasiswa/LetterController.php`
- `app/Modules/Surat/Controllers/Prodi/LetterController.php`
- `app/Modules/Surat/Controllers/StaffLetterController.php`
- `app/Modules/Surat/Controllers/VerificationController.php`
- `app/Modules/Surat/Enums/ApprovalDecision.php`
- `app/Modules/Surat/Enums/LetterStatus.php`
- `app/Modules/Surat/Enums/StepActor.php`
- `app/Modules/Surat/Events/LetterStatusChanged.php`
- `app/Modules/Surat/Exceptions/WorkflowException.php`
- `app/Modules/Surat/Listeners/SendLetterStatusNotification.php`
- `app/Modules/Surat/Models/DocumentVerificationToken.php`
- `app/Modules/Surat/Models/LetterApproval.php`
- `app/Modules/Surat/Models/LetterDocument.php`
- `app/Modules/Surat/Models/LetterSignature.php`
- `app/Modules/Surat/Models/LetterStatusHistory.php`
- `app/Modules/Surat/Models/LetterSubmission.php`
- `app/Modules/Surat/Models/LetterTemplate.php`
- `app/Modules/Surat/Models/LetterType.php`
- `app/Modules/Surat/Models/LetterWorkflow.php`
- `app/Modules/Surat/Models/SignatoryAssignment.php`
- `app/Modules/Surat/Notifications/LetterStatusNotification.php`
- `app/Modules/Surat/Policies/LetterSubmissionPolicy.php`
- `app/Modules/Surat/Requests/LetterSubmissionRequest.php`
- `app/Modules/Surat/Requests/ProcessLetterRequest.php`
- `app/Modules/Surat/Requests/SaveLetterTypeRequest.php`
- `app/Modules/Surat/Requests/SaveSignatoryRequest.php`
- `app/Modules/Surat/Requests/SaveTemplateRequest.php`
- `app/Modules/Surat/Requests/SaveWorkflowRequest.php`
- `app/Modules/Surat/Requests/SignLetterRequest.php`
- `app/Modules/Surat/Services/DocumentIntegrityService.php`
- `app/Modules/Surat/Services/DocumentVerificationService.php`
- `app/Modules/Surat/Services/LetterNumberService.php`
- `app/Modules/Surat/Services/LetterPdfService.php`
- `app/Modules/Surat/Services/LetterQueueService.php`
- `app/Modules/Surat/Services/LetterSubmissionService.php`
- `app/Modules/Surat/Services/LetterTemplateRenderer.php`
- `app/Modules/Surat/Services/LetterTimelineService.php`
- `app/Modules/Surat/Services/LetterWorkflowService.php`
- `app/Modules/Surat/Services/SignatoryResolver.php`
- `app/Modules/Surat/Services/Signing/InternalSignatureProvider.php`
- `app/Modules/Surat/Services/Signing/PsreSignatureProvider.php`
- `app/Modules/Surat/Services/Signing/SignatureProvider.php`
- `app/Services/DashboardService.php`
- `app/Support/ActivityLogger.php`
- `app/Support/Navigation.php`
- `app/Support/Qr/QrImage.php`

**config**
- `config/surat.php`

**database**
- `database/factories/LetterSubmissionFactory.php`
- `database/factories/LetterTypeFactory.php`
- `database/migrations/2026_12_01_000001_create_staff_profiles_table.php`
- `database/migrations/2026_12_01_000002_create_letter_templates_table.php`
- `database/migrations/2026_12_01_000003_create_letter_types_table.php`
- `database/migrations/2026_12_01_000004_create_signatory_assignments_table.php`
- `database/migrations/2026_12_01_000005_create_letter_submissions_table.php`
- `database/migrations/2026_12_01_000006_create_letter_process_tables.php`
- `database/migrations/2026_12_01_000007_create_announcements_and_activity_logs.php`
- `database/migrations/2026_12_05_000001_create_lecturer_pkm_schemes_and_guidance.php`
- `database/seeders/AnnouncementSeeder.php`
- `database/seeders/LetterTypeSeeder.php`

**lang**
- `lang/id/auth.php`
- `lang/id/validation.php`

**resources**
- `resources/css/base/components.css`
- `resources/css/base/layout.css`
- `resources/css/base/tokens.css`
- `resources/css/pages/admin.css`
- `resources/css/pages/chat.css`
- `resources/css/pages/dashboard.css`
- `resources/css/pages/dekanat.css`
- `resources/css/pages/documents.css`
- `resources/css/pages/dosen.css`
- `resources/css/pages/guidance.css`
- `resources/css/pages/login.css`
- `resources/css/pages/notification.css`
- `resources/css/pages/pkm.css`
- `resources/css/pages/prestasi.css`
- `resources/css/pages/prodi.css`
- `resources/css/pages/profile.css`
- `resources/css/pages/public.css`
- `resources/css/pages/reports.css`
- `resources/css/pages/search.css`
- `resources/css/pages/surat-create.css`
- `resources/css/pages/surat-detail.css`
- `resources/css/pages/surat-index.css`
- `resources/css/pages/surat-verification.css`
- `resources/js/pages/sign.js`
- `resources/js/pages/surat-create.js`
- `resources/js/pages/surat-detail.js`
- `resources/views/activity/index.blade.php`
- `resources/views/admin/announcements/form.blade.php`
- `resources/views/admin/announcements/index.blade.php`
- `resources/views/admin/users/form.blade.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/components/confirm-form.blade.php`
- `resources/views/components/empty-state.blade.php`
- `resources/views/components/icon.blade.php`
- `resources/views/components/page-header.blade.php`
- `resources/views/dashboard/staff/index.blade.php`
- `resources/views/documents/index.blade.php`
- `resources/views/modules/chat/guidance/create.blade.php`
- `resources/views/modules/chat/guidance/index.blade.php`
- `resources/views/modules/surat/admin/index.blade.php`
- `resources/views/modules/surat/admin/letter-type-form.blade.php`
- `resources/views/modules/surat/admin/letter-types.blade.php`
- `resources/views/modules/surat/admin/show.blade.php`
- `resources/views/modules/surat/admin/signatories.blade.php`
- `resources/views/modules/surat/admin/template-form.blade.php`
- `resources/views/modules/surat/admin/templates.blade.php`
- `resources/views/modules/surat/admin/workflows.blade.php`
- `resources/views/modules/surat/dekanat/index.blade.php`
- `resources/views/modules/surat/dekanat/show.blade.php`
- `resources/views/modules/surat/dosen/index.blade.php`
- `resources/views/modules/surat/dosen/show.blade.php`
- `resources/views/modules/surat/dosen/sign.blade.php`
- `resources/views/modules/surat/mahasiswa/create.blade.php`
- `resources/views/modules/surat/mahasiswa/edit.blade.php`
- `resources/views/modules/surat/mahasiswa/index.blade.php`
- `resources/views/modules/surat/mahasiswa/show.blade.php`
- `resources/views/modules/surat/partials/approval-history.blade.php`
- `resources/views/modules/surat/partials/document-preview.blade.php`
- `resources/views/modules/surat/partials/documents.blade.php`
- `resources/views/modules/surat/partials/signatures.blade.php`
- `resources/views/modules/surat/partials/status-panel.blade.php`
- `resources/views/modules/surat/partials/summary.blade.php`
- `resources/views/modules/surat/partials/timeline.blade.php`
- `resources/views/modules/surat/pdf/letter.blade.php`
- `resources/views/modules/surat/prodi/index.blade.php`
- `resources/views/modules/surat/prodi/show.blade.php`
- `resources/views/modules/surat/staff/_index.blade.php`
- `resources/views/modules/surat/staff/_show.blade.php`
- `resources/views/modules/surat/verification/index.blade.php`
- `resources/views/modules/surat/verification/show.blade.php`
- `resources/views/notifications/index.blade.php`
- `resources/views/profile/show.blade.php`
- `resources/views/reports/index.blade.php`
- `resources/views/search/index.blade.php`

**routes**
- `routes/modules/core.php`
- `routes/modules/surat.php`

**tests**
- `tests/Feature/AssetRegistrationTest.php`
- `tests/Feature/Chat/GuidanceSessionTest.php`
- `tests/Feature/PKM/SupervisorEligibilityTest.php`
- `tests/Feature/RouteSweepTest.php`
- `tests/Feature/Surat/LetterHttpTest.php`
- `tests/Feature/Surat/LetterWorkflowTest.php`
- `tests/Support/SuratFixture.php`
