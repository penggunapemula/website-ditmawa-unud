# Desain Database

27 migration berurutan (`2026_01_01_0000NN_*`) sesuai ketergantungan foreign key. Tabel bawaan Laravel (`users`, `sessions`, `cache`, `jobs`) tetap; migration pertama **menambah** kolom `role` dan `is_active` ke `users` (tidak membuat ulang tabel).

| # | Migration | Catatan |
|---|---|---|
| 01 | add_role_to_users | `role` (index), `is_active` |
| 02–04 | faculties, study_programs, academic_years | master |
| 05–06 | student_profiles, lecturer_profiles | `user_id` unique, cascade; NIM/NIDN unique |
| 07–08 | achievement_categories, achievement_levels | master |
| 09 | achievements | `student_id` restrict; `supervisor_id` nullOnDelete; `status` index; `published_at` index |
| 10–13 | achievement_members / documents / verifications / status_histories | child → cascade dari achievement |
| 14–15 | pkm_schemes, pkm_periods | min/max anggota; jendela buka–tutup |
| 16–18 | pkm_teams, pkm_team_members, pkm_supervisors | unique (team,user) & (team,lecturer) |
| 19 | pkm_submissions | `team_id` unique (1 proposal/tim); kolom SIMBELMAWA & hasil eksternal |
| 20–22 | pkm_documents, pkm_verifications, pkm_status_histories | |
| 23 | conversations | `type`, `is_group`, `title`, `context_type/context_id` (index), `status`, `created_by` |
| 24 | conversation_participants | unique (conversation,user); `joined_at`, `last_read_at` |
| 25 | messages | index (conversation_id,id); `sender_id` **restrict** |
| 26 | message_attachments | |
| 27 | notifications | tabel notifikasi database Laravel |

Kebijakan hapus: data bisnis penting (`student_id`, `sender_id`, `verifier_id`, peserta chat) memakai **restrict** agar riwayat tidak hilang; hanya data turunan (dokumen, anggota, histori) yang cascade dari induknya.
Status disimpan sebagai string dan di-cast ke PHP Enum (kompatibel MySQL & SQLite untuk test).

Dibanding ERD chat pada gambar: ditambah `title`, `is_group` (percakapan kelompok), serta `updated_at/created_at` standar; `type` berisi Bimbingan/Koordinasi/Bantuan Admin sesuai flowchart; `status` berisi active/completed.
