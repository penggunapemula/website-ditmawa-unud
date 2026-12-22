# Arsitektur Sistem — Sistem Informasi Kemahasiswaan UNUD

Pendekatan: **Modular Monolith** — satu aplikasi Laravel 12, satu database MySQL, tiga modul di `app/Modules`.
Autoload memakai PSR-4 bawaan Laravel (`App\` → `app/`), sehingga `App\Modules\Prestasi\...` otomatis termuat tanpa mengubah `composer.json`.

## 1. Struktur final (hanya file yang diimplementasikan)

```text
app/
├── Enums/            UserRole, AchievementStatus, PkmStatus, ReviewDecision, ReviewStage, ConversationType, ConversationStatus
├── Http/
│   ├── Controllers/  Controller (+AuthorizesRequests), DashboardController, Auth/AuthController
│   └── Middleware/   EnsureUserRole  (alias `role:`)
├── Models/           User, StudentProfile, LecturerProfile, Faculty, StudyProgram, AcademicYear   (model lintas-modul)
├── Providers/        AppServiceProvider, ModuleServiceProvider (policy, listener, morph map)
├── Support/          PrivateFileStorage  (penyimpanan file privat, dipakai 3 modul)
└── Modules/
    ├── Prestasi/  Controllers/{Admin,Dosen,Mahasiswa,Public}, Models, Requests, Services, Policies, Events, Listeners, Notifications
    ├── PKM/       Controllers/{Admin,Dosen,Mahasiswa,Public}, Models, Requests, Services, Policies, Events, Listeners, Notifications
    └── Chat/      Controllers, Models, Requests, Services, Policies, Events, Notifications
bootstrap/app.php, bootstrap/providers.php
database/{migrations (27), factories (5), seeders (5)}
resources/{css, js, views}   (layouts, components, auth, dashboard, modules/{prestasi,pkm,chat})
routes/{web.php, channels.php, modules/{dashboard,prestasi,pkm,chat}.php}
tests/{Feature/{Auth,Prestasi,PKM,Chat,Authorization}, Unit/{Prestasi,PKM,Chat}}
docs/, scripts/install.sh
```

Penyimpangan dari rancangan awal (dengan alasan):
- `routes/api.php` **tidak dibuat** — polling chat memakai route web berbasis sesi; tidak ada API publik.
- Ditambah: `Listeners/` (Event→Notification), `AchievementDocumentController` & `PkmDocumentController` (unduh dokumen privat), `PkmSelectionController`, `PkmSchemeController`, `PkmPeriodController`, `Save*Request`, `ChatContactResolver`, enum `ReviewDecision` & `ReviewStage`, `Support/PrivateFileStorage`. Semuanya dibutuhkan alur pada diagram.
- `PkmSchemeSeeder` ikut membuat satu periode demo; `AcademicYearSeeder` juga mengisi fakultas/prodi.

## 2. Fungsi direktori

| Direktori | Fungsi |
|---|---|
| `Enums` | Status & pilihan tetap (tidak ada string status tersebar). |
| `Models` | Model bersama: pengguna, profil, master akademik. |
| `Modules/*/Controllers` | Ringkas: Form Request → `authorize()` → Service → view/redirect/JSON. Dipisah per role. |
| `Modules/*/Services` | Logika bisnis + `DB::transaction` + pencatatan riwayat + dispatch event. |
| `Modules/*/Policies` | Hak akses per data (pemilik, dosen penanggung jawab, admin, peserta chat). |
| `Modules/*/Events, Listeners, Notifications` | Perubahan status → notifikasi database ke pihak terkait. Chat: `MessageSent` (broadcast) + `NewMessageNotification`. |
| `Support` | Utilitas lintas modul. |
| `routes/modules` | Route per modul, di-`require` sekali dari `web.php`. |
| `storage/app/private/{prestasi,pkm,chat}` | File privat (dibuat otomatis oleh `PrivateFileStorage`); tidak pernah di-link publik. |

## 3. Daftar class & namespace

**App\Enums**: `UserRole`, `AchievementStatus`, `PkmStatus`, `ReviewDecision`, `ReviewStage`, `ConversationType`, `ConversationStatus`
**App\Models**: `User`, `StudentProfile`, `LecturerProfile`, `Faculty`, `StudyProgram`, `AcademicYear`
**App\Http\Middleware**: `EnsureUserRole` · **App\Support**: `PrivateFileStorage` · **App\Providers**: `ModuleServiceProvider`

**App\Modules\Prestasi**
- `Models\` Achievement, AchievementCategory, AchievementLevel, AchievementMember, AchievementDocument, AchievementVerification, AchievementStatusHistory
- `Services\` AchievementService, AchievementVerificationService, AchievementPublicationService
- `Requests\` StoreAchievementRequest, UpdateAchievementRequest, ReviewAchievementRequest
- `Policies\AchievementPolicy` · `Events\AchievementStatusChanged` · `Listeners\SendAchievementStatusNotification` · `Notifications\AchievementStatusNotification`
- `Controllers\` Mahasiswa\AchievementSubmissionController, Dosen\AchievementReviewController, Admin\AchievementController, Admin\AchievementVerificationController, Public\PublicAchievementController, AchievementDocumentController

**App\Modules\PKM**
- `Models\` PkmScheme, PkmPeriod, PkmTeam, PkmTeamMember, PkmSupervisor, PkmSubmission, PkmDocument, PkmVerification, PkmStatusHistory
- `Services\` PkmTeamService, PkmSubmissionService, PkmVerificationService, PkmSelectionService
- `Requests\` StorePkmTeamRequest, StorePkmSubmissionRequest, UpdatePkmSubmissionRequest, ReviewPkmSubmissionRequest, SavePkmSchemeRequest, SavePkmPeriodRequest
- `Policies\` PkmTeamPolicy, PkmSubmissionPolicy · `Events\PkmStatusChanged` · `Listeners\SendPkmStatusNotification` · `Notifications\PkmStatusNotification`
- `Controllers\` Mahasiswa\{PkmTeamController, PkmSubmissionController}, Dosen\PkmSupervisionController, Admin\{PkmVerificationController, PkmSelectionController, PkmSchemeController, PkmPeriodController}, Public\PublicPkmController, PkmDocumentController

**App\Modules\Chat**
- `Models\` Conversation, ConversationParticipant, Message, MessageAttachment
- `Services\` ConversationService, MessageService, AttachmentService, ChatContactResolver
- `Requests\` CreateConversationRequest, SendMessageRequest · `Policies\ConversationPolicy` · `Events\MessageSent` · `Notifications\NewMessageNotification`
- `Controllers\` ConversationController, MessageController, AttachmentController

## 4. Hubungan antar modul

```mermaid
flowchart LR
  Shared[App\Models + Enums + Support] --> Prestasi & PKM & Chat
  Prestasi -- "Chat memakai konteks: achievement" --> Chat
  PKM -- "Chat memakai konteks: pkm_submission" --> Chat
  Chat -. "ChatContactResolver membaca relasi pembimbing" .-> Prestasi
  Chat -. "idem" .-> PKM
```
- Prestasi dan PKM **tidak saling bergantung**.
- Chat bergantung pada Prestasi/PKM hanya melalui (a) `conversations.context_type/context_id` (morph map `achievement`, `pkm_submission`) dan (b) `ChatContactResolver` untuk aturan "dosen ↔ mahasiswa harus punya hubungan bimbingan". Akses konteks diperiksa lewat `Gate` (policy modul asal).
- Prestasi/PKM tidak mengimpor Chat; tombol chat di view memanggil route `chat.store` dengan konteks.

## 5. Alur & aturan bisnis (dari diagram)

**Prestasi**: Draft → Menunggu Verifikasi Dosen → (Perlu Revisi Dosen | Ditolak Dosen | Menunggu Verifikasi Admin) → (Perlu Revisi Admin | Ditolak Admin | Disetujui → dipublikasikan/arsip). Revisi dikirim ulang: revisi dosen → ke dosen, revisi admin → ke admin.

**PKM**: buat tim (periode dibuka, jumlah anggota sesuai skema, pilih pembimbing) → draft & bimbingan (chat) → kirim (validasi data/dokumen) → Menunggu Persetujuan Dosen → Menunggu Pemeriksaan Admin → Seleksi Internal → (Tidak Lolos Internal | dicatat SIMBELMAWA → Menunggu Hasil Eksternal → Didanai | Tidak Didanai). Revisi/penolakan di tiap tahap sesuai flowchart.

**Chat**: tipe Bimbingan / Koordinasi / Bantuan Admin; pribadi atau grup; percakapan aktif yang sama dipakai ulang; status Selesai menutup pengiriman tetapi riwayat tetap dapat dibaca; `last_read_at` per peserta melacak status baca.
Hak kontak: Admin ↔ semua; Mahasiswa ↔ Dosen hanya bila ada hubungan pembimbingan; Mahasiswa ↔ Mahasiswa tidak langsung; grup hanya dibuat Dosen/Admin.

## 6. Daftar route

Semua route (kecuali publik & login) memakai `auth`; per role memakai `role:<role>`.

| Nama | Method & URI |
|---|---|
| `home`, `login`, `login.attempt`, `logout` | `/`, `/login`, `POST /login`, `POST /logout` |
| `dashboard`, `dashboard.{admin,dosen,mahasiswa}`, `notifications.read` | `/dashboard[/role]`, `POST /notifikasi/{id}/baca` |
| `prestasi.public.index/show` | `GET /prestasi-publik[/{achievement}]` (tanpa login) |
| `prestasi.document.download` | `GET /prestasi/dokumen/{document}` |
| `prestasi.mahasiswa.index/create/store/show/edit/update/submit` | `/prestasi/mahasiswa/...` |
| `prestasi.dosen.index/show/review` | `/prestasi/dosen/...` (`POST .../review`) |
| `prestasi.admin.index/show/verify` | `/prestasi/admin/...` (`POST .../verifikasi`) |
| `pkm.public.index` | `GET /pkm-publik` |
| `pkm.document.download` | `GET /pkm/dokumen/{document}` |
| `pkm.mahasiswa.index`, `.team.create/store/show`, `.submission.create/store/show/edit/update/submit` | `/pkm/mahasiswa/...` |
| `pkm.dosen.supervision/show/review` | `/pkm/dosen/...` |
| `pkm.admin.index/show/verify`, `.selection.internal/external`, `.scheme.index/store/destroy`, `.period.index/store/destroy` | `/pkm/admin/...` |
| `chat.index/create/store/show/complete` | `/chat`, `/chat/baru`, `POST /chat`, `/chat/{c}`, `PATCH /chat/{c}/selesai` |
| `chat.message.index/store` | `GET|POST /chat/{c}/pesan` (polling JSON / kirim) |
| `chat.attachment.download` | `GET /chat/lampiran/{attachment}` |
| `/broadcasting/auth` | otomatis dari `withBroadcasting()` |

## 7. Keamanan
Policy per data; middleware role; file privat (disk `local`, diunduh lewat controller yang memeriksa policy); Form Request memvalidasi tipe/ukuran file; akun `is_active=false` tidak dapat login/akses; private channel `conversations.{id}` hanya untuk peserta; CSRF aktif; transaksi DB pada semua proses multi-tabel.
