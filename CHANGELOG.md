# Catatan perubahan

## 2026-12-28: menu Tentang disederhanakan

- "Tentang" langsung membuka Profil; di halamannya hanya ada pilihan Profil dan Organisasi.
- Daftar isi halaman Profil dihapus dan isinya ditata ulang. Bagian yang belum diisi tidak ditampilkan.
- "Apakah informasi ini membantu?" dihapus dari semua halaman beserta ringkasannya di dasbor. Data lama tetap tersimpan.

## 2026-12-28: kemudahan pakai

- Saran pencarian muncul saat mengetik di beranda dan halaman Pencarian (bisa dipilih dengan papan ketik).
- Pilihan kebutuhan di beranda terlihat semua pada layar HP.
- Area sentuh tautan kecil diperbesar menjadi 44px.

## 2026-12-28: pengembangan beranda

- Bagian baru "Mulai dari kebutuhan Anda" dengan lima tab kebutuhan mahasiswa.
- "Tenggat terdekat" dengan hitung mundur di bagian atas beranda (muncul bila ada pendaftaran terbuka).
- Ikon pintasan, penanda judul bagian, dan gerak foto saat digulir.
- Pendar latar pada judul halaman dibuang.

## 2026-12-28: perbaikan tampilan

- Bilah filter statistik tidak lagi menempel dan menimpa isi.
- Tata letak halaman Kontak dirapikan; "Buka peta" mencari alamat di Google Maps bila tautan peta kosong.
- Tombol "Perbesar teks" dan "Kurangi animasi" dihapus. Pengaturan "kurangi gerak" di perangkat tetap dihormati.
- Navigasi lebih terbaca; tambahan animasi dan efek pada kartu, judul halaman, dan beranda.

## 2026-12-26: redesign dan penyederhanaan dua pengguna

### Ditambahkan
- Desain "Lingkar Udayana" dengan Liquid Glass di publik, login, dan operator.
- Beasiswa, statistik publik, Ormawa dan UKM, aspirasi, panduan mahasiswa baru, cerita, konseling, kalender tenggat, pencari layanan, cek berkas, alur pendaftaran yang dapat diedit, PWA.
- Impor, pustaka media, log, Sampah, cadangan, lupa sandi, keluar otomatis, susun bertingkat menu dan struktur, pratinjau banner.
- Migrasi tambahan: `2027_01_01_000000_add_ditmawa_features.php` dan `2027_01_02_000000_fill_announcement_slugs.php` (perbaikan data lama).

### Diubah
- Hanya pengunjung dan operator. Sidebar tanpa menu ganda.
- Unggah gambar maksimal 4 MB (sebelumnya 100 MB).
- Seeder akun demo diganti akun operator dari `.env`; akun demo lama dinonaktifkan.
- Dependensi JS dibuang: axios, concurrently, laravel-echo, pusher-js. Ditambah: font Plus Jakarta Sans lokal.

### Rute yang dibuang
- Verifikasi dan seleksi berbasis akun: `pkm.admin.verify`, `pkm.admin.selection.*`, `pkm.admin.reviewer.assign`, `pkm.admin.rubric.store`, `prestasi.admin.verify`, `pkm.monitoring.show`, `pkm.monitoring.mentor`, `pkm.monitoring.complete`, `pkm.monitoring.evidence`.
- Seluruh rute mahasiswa, dosen, chat bimbingan, pengguna, dokumen pribadi, dan notifikasi.

## Berkas yang dihapus (526)

Beberapa nama (misalnya model atau migrasi modul) dipakai lagi dengan isi baru; daftar ini hanya memuat berkas yang benar-benar tidak ada lagi.

### Alur pengajuan dan verifikasi berbasis akun mahasiswa atau dosen; diganti pengelolaan operator (111)

- `app/Modules/PKM/Controllers/Admin/PkmPeriodController.php`
- `app/Modules/PKM/Controllers/Admin/PkmSchemeController.php`
- `app/Modules/PKM/Controllers/Admin/PkmSelectionController.php`
- `app/Modules/PKM/Controllers/Admin/PkmVerificationController.php`
- `app/Modules/PKM/Controllers/Dosen/PkmSupervisionController.php`
- `app/Modules/PKM/Controllers/Mahasiswa/PkmSubmissionController.php`
- `app/Modules/PKM/Controllers/Mahasiswa/PkmTeamController.php`
- `app/Modules/PKM/Controllers/PkmDocumentController.php`
- `app/Modules/PKM/Controllers/Public/PublicPkmController.php`
- `app/Modules/PKM/Events/PkmStatusChanged.php`
- `app/Modules/PKM/Http/Controllers/Admin/PkmPeriodController.php`
- `app/Modules/PKM/Http/Controllers/Admin/PkmReviewerAssignmentController.php`
- `app/Modules/PKM/Http/Controllers/Admin/PkmRubricController.php`
- `app/Modules/PKM/Http/Controllers/Admin/PkmSchemeController.php`
- `app/Modules/PKM/Http/Controllers/Admin/PkmSelectionController.php`
- `app/Modules/PKM/Http/Controllers/Admin/PkmVerificationController.php`
- `app/Modules/PKM/Http/Controllers/Dosen/PkmReviewController.php`
- `app/Modules/PKM/Http/Controllers/Dosen/PkmSupervisionController.php`
- `app/Modules/PKM/Http/Controllers/Mahasiswa/PkmSubmissionController.php`
- `app/Modules/PKM/Http/Controllers/Mahasiswa/PkmTeamController.php`
- `app/Modules/PKM/Http/Controllers/PkmDocumentController.php`
- `app/Modules/PKM/Http/Controllers/PkmMonitoringController.php`
- `app/Modules/PKM/Http/Controllers/Public/PublicPkmController.php`
- `app/Modules/PKM/Http/Requests/AssignPkmReviewerRequest.php`
- `app/Modules/PKM/Http/Requests/DeclarePkmConflictRequest.php`
- `app/Modules/PKM/Http/Requests/RecordPkmNationalResultRequest.php`
- `app/Modules/PKM/Http/Requests/RecordPkmNationalSubmissionRequest.php`
- `app/Modules/PKM/Http/Requests/ReviewPkmSubmissionRequest.php`
- `app/Modules/PKM/Http/Requests/SavePkmPeriodRequest.php`
- `app/Modules/PKM/Http/Requests/SavePkmSchemeRequest.php`
- `app/Modules/PKM/Http/Requests/StorePkmSubmissionRequest.php`
- `app/Modules/PKM/Http/Requests/StorePkmTeamRequest.php`
- `app/Modules/PKM/Http/Requests/SubmitPkmReviewRequest.php`
- `app/Modules/PKM/Http/Requests/UpdatePkmSubmissionRequest.php`
- `app/Modules/PKM/Listeners/SendPkmStatusNotification.php`
- `app/Modules/PKM/Models/PkmVerification.php`
- `app/Modules/PKM/Notifications/PkmStatusNotification.php`
- `app/Modules/PKM/Policies/PkmSubmissionPolicy.php`
- `app/Modules/PKM/Policies/PkmTeamPolicy.php`
- `app/Modules/PKM/Requests/ReviewPkmSubmissionRequest.php`
- `app/Modules/PKM/Requests/SavePkmPeriodRequest.php`
- `app/Modules/PKM/Requests/SavePkmSchemeRequest.php`
- `app/Modules/PKM/Requests/StorePkmSubmissionRequest.php`
- `app/Modules/PKM/Requests/StorePkmTeamRequest.php`
- `app/Modules/PKM/Requests/UpdatePkmSubmissionRequest.php`
- `app/Modules/PKM/Resources/css/pkm.css`
- `app/Modules/PKM/Resources/js/pkm.js`
- `app/Modules/PKM/Resources/views/admin/index.blade.php`
- `app/Modules/PKM/Resources/views/admin/periods.blade.php`
- `app/Modules/PKM/Resources/views/admin/schemes.blade.php`
- `app/Modules/PKM/Resources/views/admin/show.blade.php`
- `app/Modules/PKM/Resources/views/dosen/index.blade.php`
- `app/Modules/PKM/Resources/views/dosen/reviewer-index.blade.php`
- `app/Modules/PKM/Resources/views/dosen/reviewer-show.blade.php`
- `app/Modules/PKM/Resources/views/dosen/show.blade.php`
- `app/Modules/PKM/Resources/views/mahasiswa/index.blade.php`
- `app/Modules/PKM/Resources/views/mahasiswa/submission-form.blade.php`
- `app/Modules/PKM/Resources/views/mahasiswa/submission-show.blade.php`
- `app/Modules/PKM/Resources/views/mahasiswa/team-create.blade.php`
- `app/Modules/PKM/Resources/views/mahasiswa/team-show.blade.php`
- `app/Modules/PKM/Resources/views/monitoring/index.blade.php`
- `app/Modules/PKM/Resources/views/monitoring/show.blade.php`
- `app/Modules/PKM/Resources/views/partials/detail.blade.php`
- `app/Modules/PKM/Resources/views/public/index.blade.php`
- `app/Modules/PKM/Services/PkmMonitoringService.php`
- `app/Modules/PKM/Services/PkmReviewService.php`
- `app/Modules/PKM/Services/PkmSelectionService.php`
- `app/Modules/PKM/Services/PkmSubmissionService.php`
- `app/Modules/PKM/Services/PkmTeamService.php`
- `app/Modules/PKM/Services/PkmVerificationService.php`
- `app/Modules/PKM/Services/SupervisorEligibility.php`
- `app/Modules/Prestasi/Controllers/AchievementDocumentController.php`
- `app/Modules/Prestasi/Controllers/Admin/AchievementController.php`
- `app/Modules/Prestasi/Controllers/Admin/AchievementVerificationController.php`
- `app/Modules/Prestasi/Controllers/Dosen/AchievementReviewController.php`
- `app/Modules/Prestasi/Controllers/Mahasiswa/AchievementSubmissionController.php`
- `app/Modules/Prestasi/Controllers/Public/PublicAchievementController.php`
- `app/Modules/Prestasi/Events/AchievementStatusChanged.php`
- `app/Modules/Prestasi/Http/Controllers/AchievementDocumentController.php`
- `app/Modules/Prestasi/Http/Controllers/Admin/AchievementController.php`
- `app/Modules/Prestasi/Http/Controllers/Admin/AchievementVerificationController.php`
- `app/Modules/Prestasi/Http/Controllers/Dosen/AchievementReviewController.php`
- `app/Modules/Prestasi/Http/Controllers/Mahasiswa/AchievementSubmissionController.php`
- `app/Modules/Prestasi/Http/Controllers/Public/PublicAchievementController.php`
- `app/Modules/Prestasi/Http/Requests/ReviewAchievementRequest.php`
- `app/Modules/Prestasi/Http/Requests/StoreAchievementRequest.php`
- `app/Modules/Prestasi/Http/Requests/UpdateAchievementRequest.php`
- `app/Modules/Prestasi/Listeners/SendAchievementStatusNotification.php`
- `app/Modules/Prestasi/Models/AchievementVerification.php`
- `app/Modules/Prestasi/Notifications/AchievementStatusNotification.php`
- `app/Modules/Prestasi/Policies/AchievementPolicy.php`
- `app/Modules/Prestasi/Requests/ReviewAchievementRequest.php`
- `app/Modules/Prestasi/Requests/StoreAchievementRequest.php`
- `app/Modules/Prestasi/Requests/UpdateAchievementRequest.php`
- `app/Modules/Prestasi/Resources/css/prestasi.css`
- `app/Modules/Prestasi/Resources/js/prestasi.js`
- `app/Modules/Prestasi/Resources/views/admin/index.blade.php`
- `app/Modules/Prestasi/Resources/views/admin/show.blade.php`
- `app/Modules/Prestasi/Resources/views/dosen/index.blade.php`
- `app/Modules/Prestasi/Resources/views/dosen/show.blade.php`
- `app/Modules/Prestasi/Resources/views/mahasiswa/_form.blade.php`
- `app/Modules/Prestasi/Resources/views/mahasiswa/create.blade.php`
- `app/Modules/Prestasi/Resources/views/mahasiswa/edit.blade.php`
- `app/Modules/Prestasi/Resources/views/mahasiswa/index.blade.php`
- `app/Modules/Prestasi/Resources/views/mahasiswa/show.blade.php`
- `app/Modules/Prestasi/Resources/views/partials/detail.blade.php`
- `app/Modules/Prestasi/Resources/views/public/index.blade.php`
- `app/Modules/Prestasi/Resources/views/public/show.blade.php`
- `app/Modules/Prestasi/Services/AchievementPublicationService.php`
- `app/Modules/Prestasi/Services/AchievementService.php`
- `app/Modules/Prestasi/Services/AchievementVerificationService.php`

### Berkas rute yang tidak dimuat atau tidak lagi dipakai (9)

- `routes/channels.php`
- `routes/core/account.php`
- `routes/core/dashboard.php`
- `routes/modules/chat.php`
- `routes/modules/core.php`
- `routes/modules/dashboard.php`
- `routes/modules/operator.php`
- `routes/modules/pkm.php`
- `routes/modules/prestasi.php`

### Berkas tampilan bertumpuk, diganti struktur CSS dan JS baru (54)

- `resources/css/base/components.css`
- `resources/css/base/layout.css`
- `resources/css/base/reset.css`
- `resources/css/base/tokens.css`
- `resources/css/components/buttons.css`
- `resources/css/components/feedback.css`
- `resources/css/components/flow.css`
- `resources/css/components/forms.css`
- `resources/css/components/misc.css`
- `resources/css/components/surfaces.css`
- `resources/css/components/tables.css`
- `resources/css/design.css`
- `resources/css/experience.css`
- `resources/css/glass.css`
- `resources/css/kampus.css`
- `resources/css/layout/auth.css`
- `resources/css/layout/consistency.css`
- `resources/css/layout/public.css`
- `resources/css/layout/shell.css`
- `resources/css/liquid.css`
- `resources/css/modern.css`
- `resources/css/modules/chat.css`
- `resources/css/modules/pkm.css`
- `resources/css/modules/prestasi.css`
- `resources/css/next-level.css`
- `resources/css/operator.css`
- `resources/css/pages/account.css`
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
- `resources/css/pages/reports.css`
- `resources/css/pages/search.css`
- `resources/css/polish.css`
- `resources/css/reading.css`
- `resources/css/redesign.css`
- `resources/css/unud.css`
- `resources/js/bootstrap.js`
- `resources/js/modules/chat.js`
- `resources/js/modules/echo.js`
- `resources/js/modules/pkm.js`
- `resources/js/modules/prestasi.js`
- `resources/js/operator.js`
- `resources/js/pages/sign.js`
- `resources/js/ruang.js`

### Catatan dan skrip pemasangan usang (3)

- `.env.example.append`
- `composer.require.txt`
- `scripts/install.sh`

### Chat bimbingan dosen dan mahasiswa (live chat pengunjung tetap ada) (44)

- `app/Modules/Chat/Controllers/AttachmentController.php`
- `app/Modules/Chat/Controllers/ConversationController.php`
- `app/Modules/Chat/Controllers/GuidanceController.php`
- `app/Modules/Chat/Controllers/MessageController.php`
- `app/Modules/Chat/Enums/ConversationStatus.php`
- `app/Modules/Chat/Enums/ConversationType.php`
- `app/Modules/Chat/Enums/GuidanceStatus.php`
- `app/Modules/Chat/Events/MessageSent.php`
- `app/Modules/Chat/Http/Controllers/AttachmentController.php`
- `app/Modules/Chat/Http/Controllers/ConversationController.php`
- `app/Modules/Chat/Http/Controllers/GuidanceController.php`
- `app/Modules/Chat/Http/Controllers/MessageController.php`
- `app/Modules/Chat/Http/Requests/CreateConversationRequest.php`
- `app/Modules/Chat/Http/Requests/GuidanceRequest.php`
- `app/Modules/Chat/Http/Requests/SendMessageRequest.php`
- `app/Modules/Chat/Models/Conversation.php`
- `app/Modules/Chat/Models/ConversationParticipant.php`
- `app/Modules/Chat/Models/GuidanceSession.php`
- `app/Modules/Chat/Models/Message.php`
- `app/Modules/Chat/Models/MessageAttachment.php`
- `app/Modules/Chat/Notifications/GuidanceNotification.php`
- `app/Modules/Chat/Notifications/NewMessageNotification.php`
- `app/Modules/Chat/Policies/ConversationPolicy.php`
- `app/Modules/Chat/Policies/GuidanceSessionPolicy.php`
- `app/Modules/Chat/Providers/ChatServiceProvider.php`
- `app/Modules/Chat/Requests/CreateConversationRequest.php`
- `app/Modules/Chat/Requests/GuidanceRequest.php`
- `app/Modules/Chat/Requests/SendMessageRequest.php`
- `app/Modules/Chat/Resources/css/chat.css`
- `app/Modules/Chat/Resources/css/guidance.css`
- `app/Modules/Chat/Resources/js/chat.js`
- `app/Modules/Chat/Resources/js/echo.js`
- `app/Modules/Chat/Resources/views/create.blade.php`
- `app/Modules/Chat/Resources/views/guidance/create.blade.php`
- `app/Modules/Chat/Resources/views/guidance/index.blade.php`
- `app/Modules/Chat/Resources/views/index.blade.php`
- `app/Modules/Chat/Resources/views/partials/messages.blade.php`
- `app/Modules/Chat/Resources/views/show.blade.php`
- `app/Modules/Chat/Routes/web.php`
- `app/Modules/Chat/Services/AttachmentService.php`
- `app/Modules/Chat/Services/ChatContactResolver.php`
- `app/Modules/Chat/Services/ConversationService.php`
- `app/Modules/Chat/Services/GuidanceService.php`
- `app/Modules/Chat/Services/MessageService.php`

### Dokumentasi usang atau ganda (12)

- `docs/BIMBINGAN-DAN-PKM.md`
- `docs/CHANGELOG-PENGEMBANGAN.md`
- `docs/INTEGRASI-SIMAK.md`
- `docs/MODUL-SURAT-DAN-TTE.md`
- `docs/PANDUAN-INSTALASI.md`
- `docs/STRUKTUR-PROYEK.md`
- `docs/database-design.md`
- `docs/diagrams.md`
- `docs/erd.md`
- `docs/installation-guide.md`
- `docs/status-srs.csv`
- `docs/system-architecture.md`

### Kode khusus peran mahasiswa atau dosen, atau digantikan struktur controller baru (43)

- `app/Console/Commands/SimakSecret.php`
- `app/Console/Commands/SimakToken.php`
- `app/Enums/AchievementStatus.php`
- `app/Enums/ConversationStatus.php`
- `app/Enums/ConversationType.php`
- `app/Enums/GuidanceStatus.php`
- `app/Enums/PkmStatus.php`
- `app/Enums/ReviewDecision.php`
- `app/Enums/ReviewStage.php`
- `app/Enums/UserRole.php`
- `app/Http/Controllers/ActivityController.php`
- `app/Http/Controllers/Admin/AnnouncementController.php`
- `app/Http/Controllers/Admin/UserController.php`
- `app/Http/Controllers/Auth/SsoController.php`
- `app/Http/Controllers/CompetitionController.php`
- `app/Http/Controllers/CompetitionDetailController.php`
- `app/Http/Controllers/CompetitionReviewController.php`
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/DocumentCenterController.php`
- `app/Http/Controllers/GlobalSearchController.php`
- `app/Http/Controllers/NotificationController.php`
- `app/Http/Controllers/Operator/CmsController.php`
- `app/Http/Controllers/Operator/ContentController.php`
- `app/Http/Controllers/Operator/InsightsController.php`
- `app/Http/Controllers/Operator/ScheduleController.php`
- `app/Http/Controllers/ProfileController.php`
- `app/Http/Controllers/Public/DirectoratePublicController.php`
- `app/Http/Controllers/ReportController.php`
- `app/Http/Middleware/EnsureUserRole.php`
- `app/Http/Middleware/FrameProtection.php`
- `app/Models/BudgetItem.php`
- `app/Models/CompetitionReview.php`
- `app/Models/Expense.php`
- `app/Models/LecturerProfile.php`
- `app/Models/ProgressReport.php`
- `app/Models/Recognition.php`
- `app/Models/StaffProfile.php`
- `app/Models/StudentProfile.php`
- `app/Providers/ModuleServiceProvider.php`
- `app/Services/DashboardService.php`
- `app/Services/DirectorateWebsiteService.php`
- `app/Support/PrivateFileStorage.php`
- `app/Support/Qr/QrImage.php`

### Konfigurasi fitur yang dibuang atau sudah pindah ke database (5)

- `config/competition_fields.php`
- `config/competition_rubric.php`
- `config/competition_team.php`
- `config/organisasi.php`
- `config/portals.php`

### SSO SIMAK untuk login mahasiswa dan dosen (5)

- `app/Support/Simak/SimakIdentity.php`
- `app/Support/Simak/SimakTokenException.php`
- `app/Support/Simak/SimakTokenVerifier.php`
- `app/Support/Simak/SimakUserProvisioner.php`
- `config/simak.php`

### Seeder, factory, atau dump lama (migrasi dan data tidak dihapus) (15)

- `database/db_kemahasiswaan.sql`
- `database/factories/AchievementFactory.php`
- `database/factories/PkmPeriodFactory.php`
- `database/factories/PkmSchemeFactory.php`
- `database/factories/PkmSubmissionFactory.php`
- `database/seeders/AcademicYearSeeder.php`
- `database/seeders/AchievementCategorySeeder.php`
- `database/seeders/AnnouncementSeeder.php`
- `database/seeders/DemoDataSeeder.php`
- `database/seeders/DirectorateContentSeeder.php`
- `database/seeders/KompetisiSeeder.php`
- `database/seeders/KontenContohSeeder.php`
- `database/seeders/OrganisasiSeeder.php`
- `database/seeders/PkmSchemeSeeder.php`
- `database/seeders/UserSeeder.php`

### Sisa modul Surat yang sudah dihapus lewat migrasi (94)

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
- `config/surat.php`
- `database/factories/LetterSubmissionFactory.php`
- `database/factories/LetterTypeFactory.php`
- `database/seeders/LetterTypeSeeder.php`
- `resources/css/pages/surat-create.css`
- `resources/css/pages/surat-detail.css`
- `resources/css/pages/surat-index.css`
- `resources/css/pages/surat-verification.css`
- `resources/js/pages/surat-create.js`
- `resources/js/pages/surat-detail.js`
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
- `routes/modules/surat.php`
- `tests/Feature/Surat/LetterHttpTest.php`
- `tests/Feature/Surat/LetterWorkflowTest.php`
- `tests/Support/SuratFixture.php`

### Tes fitur yang dibuang atau susunan lama; diganti tes Pest baru (30)

- `tests/Feature/AssetRegistrationTest.php`
- `tests/Feature/Auth/LoginTest.php`
- `tests/Feature/Auth/SimakSsoTest.php`
- `tests/Feature/Authorization/RoleAccessTest.php`
- `tests/Feature/BudgetTest.php`
- `tests/Feature/Chat/ConversationAccessTest.php`
- `tests/Feature/Chat/GuidanceSessionTest.php`
- `tests/Feature/Chat/MessageTest.php`
- `tests/Feature/CompetitionDetailTest.php`
- `tests/Feature/ExampleTest.php`
- `tests/Feature/KompetisiTest.php`
- `tests/Feature/NewsVideoTest.php`
- `tests/Feature/Operator/InsightsTest.php`
- `tests/Feature/OperatorContentTest.php`
- `tests/Feature/OperatorLoginTest.php`
- `tests/Feature/OrganisasiTest.php`
- `tests/Feature/PKM/PkmMonitoringTest.php`
- `tests/Feature/PKM/PkmReviewWorkflowTest.php`
- `tests/Feature/PKM/PkmSubmissionTest.php`
- `tests/Feature/PKM/PkmVerificationTest.php`
- `tests/Feature/PKM/SupervisorEligibilityTest.php`
- `tests/Feature/Prestasi/AchievementSubmissionTest.php`
- `tests/Feature/Prestasi/AchievementVerificationTest.php`
- `tests/Feature/PublicReadingListTest.php`
- `tests/Feature/RouteSweepTest.php`
- `tests/Feature/TahapanTest.php`
- `tests/Unit/Chat/ChatContactResolverTest.php`
- `tests/Unit/ExampleTest.php`
- `tests/Unit/PKM/PkmStatusTest.php`
- `tests/Unit/Prestasi/AchievementStatusTest.php`

### View lama atau tanpa rute, diganti tata letak baru (101)

- `resources/views/activity/index.blade.php`
- `resources/views/admin/announcements/form.blade.php`
- `resources/views/admin/announcements/index.blade.php`
- `resources/views/admin/users/form.blade.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/auth/simak-required.blade.php`
- `resources/views/competition-budget.blade.php`
- `resources/views/competition-detail.blade.php`
- `resources/views/competition-recap.blade.php`
- `resources/views/competition-reviews.blade.php`
- `resources/views/competition-scores.blade.php`
- `resources/views/competitions.blade.php`
- `resources/views/components/alert.blade.php`
- `resources/views/components/bottom-nav.blade.php`
- `resources/views/components/breadcrumb.blade.php`
- `resources/views/components/chat-bubble.blade.php`
- `resources/views/components/chat-conversation-list.blade.php`
- `resources/views/components/chat-input.blade.php`
- `resources/views/components/chat-start.blade.php`
- `resources/views/components/confirm-form.blade.php`
- `resources/views/components/data-table.blade.php`
- `resources/views/components/document-list.blade.php`
- `resources/views/components/empty-state.blade.php`
- `resources/views/components/field.blade.php`
- `resources/views/components/info-panel.blade.php`
- `resources/views/components/modal.blade.php`
- `resources/views/components/notification-dropdown.blade.php`
- `resources/views/components/page-header.blade.php`
- `resources/views/components/pagination.blade.php`
- `resources/views/components/review-form.blade.php`
- `resources/views/components/select.blade.php`
- `resources/views/components/sidebar.blade.php`
- `resources/views/components/stage-track.blade.php`
- `resources/views/components/status-badge.blade.php`
- `resources/views/components/topbar.blade.php`
- `resources/views/components/user-dropdown.blade.php`
- `resources/views/dashboard/admin/index.blade.php`
- `resources/views/dashboard/dosen/index.blade.php`
- `resources/views/dashboard/mahasiswa/index.blade.php`
- `resources/views/dashboard/staff/index.blade.php`
- `resources/views/documents/index.blade.php`
- `resources/views/live-chat/inbox.blade.php`
- `resources/views/live-chat/widget.blade.php`
- `resources/views/modules/chat/create.blade.php`
- `resources/views/modules/chat/guidance/create.blade.php`
- `resources/views/modules/chat/guidance/index.blade.php`
- `resources/views/modules/chat/index.blade.php`
- `resources/views/modules/chat/partials/messages.blade.php`
- `resources/views/modules/chat/show.blade.php`
- `resources/views/modules/pkm/admin/index.blade.php`
- `resources/views/modules/pkm/admin/periods.blade.php`
- `resources/views/modules/pkm/admin/schemes.blade.php`
- `resources/views/modules/pkm/admin/show.blade.php`
- `resources/views/modules/pkm/dosen/index.blade.php`
- `resources/views/modules/pkm/dosen/show.blade.php`
- `resources/views/modules/pkm/mahasiswa/index.blade.php`
- `resources/views/modules/pkm/mahasiswa/submission-form.blade.php`
- `resources/views/modules/pkm/mahasiswa/submission-show.blade.php`
- `resources/views/modules/pkm/mahasiswa/team-create.blade.php`
- `resources/views/modules/pkm/mahasiswa/team-show.blade.php`
- `resources/views/modules/pkm/partials/detail.blade.php`
- `resources/views/modules/pkm/public/index.blade.php`
- `resources/views/modules/prestasi/admin/index.blade.php`
- `resources/views/modules/prestasi/admin/show.blade.php`
- `resources/views/modules/prestasi/dosen/index.blade.php`
- `resources/views/modules/prestasi/dosen/show.blade.php`
- `resources/views/modules/prestasi/mahasiswa/_form.blade.php`
- `resources/views/modules/prestasi/mahasiswa/create.blade.php`
- `resources/views/modules/prestasi/mahasiswa/edit.blade.php`
- `resources/views/modules/prestasi/mahasiswa/index.blade.php`
- `resources/views/modules/prestasi/mahasiswa/show.blade.php`
- `resources/views/modules/prestasi/partials/detail.blade.php`
- `resources/views/modules/prestasi/public/index.blade.php`
- `resources/views/modules/prestasi/public/show.blade.php`
- `resources/views/notifications/index.blade.php`
- `resources/views/operator/cms/section.blade.php`
- `resources/views/operator/news/form.blade.php`
- `resources/views/operator/news/index.blade.php`
- `resources/views/operator/partials/list.blade.php`
- `resources/views/operator/reports/index.blade.php`
- `resources/views/operator/reports/pdf.blade.php`
- `resources/views/operator/schedule.blade.php`
- `resources/views/portfolio.blade.php`
- `resources/views/profile/show.blade.php`
- `resources/views/public/about.blade.php`
- `resources/views/public/announcement-show.blade.php`
- `resources/views/public/announcements.blade.php`
- `resources/views/public/landing.blade.php`
- `resources/views/public/org-node.blade.php`
- `resources/views/public/partials/avatar.blade.php`
- `resources/views/public/partials/flowchart.blade.php`
- `resources/views/public/partials/flows.blade.php`
- `resources/views/public/partials/hub.blade.php`
- `resources/views/public/partials/portals.blade.php`
- `resources/views/public/student.blade.php`
- `resources/views/public/vision.blade.php`
- `resources/views/reports/index.blade.php`
- `resources/views/search/index.blade.php`
- `resources/views/welcome-public.blade.php`
- `resources/views/welcome.blade.php`
