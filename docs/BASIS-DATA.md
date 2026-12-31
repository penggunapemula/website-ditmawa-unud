# Basis data

Dibuat dari skema hasil `php artisan migrate`. Sumber kebenarannya berkas migrasi di `database/migrations/` dan `app/Modules/*/Database/Migrations/`.

## Isi website

| Tabel | Kolom |
|---|---|
| `agendas` | id, title, slug, description, poster, location, start_at, end_at, registration_url, organizer, status, created_by, created_at, updated_at, deleted_at |
| `announcements` | id, title, body, category, is_published, published_at, expires_at, created_by, created_at, updated_at, slug, announcement_number, excerpt, priority, attachment, external_url, deleted_at |
| `banners` | id, title, subtitle, image, button_text, button_url, sort_order, is_active, starts_at, ends_at, created_at, updated_at, deleted_at |
| `documents` | id, category, title, description, file_path, original_filename, mime_type, file_size, download_count, is_public, published_at, created_by, created_at, updated_at, deleted_at |
| `external_links` | id, name, category, description, logo, url, target, sort_order, is_active, created_at, updated_at, deleted_at, checked_at, check_result |
| `faqs` | id, category, question, answer, sort_order, is_active, created_at, updated_at, deleted_at |
| `flows` | id, program, title, steps, register_url, is_sample, is_published, sort_order, created_at, updated_at, deleted_at |
| `galleries` | id, title, slug, description, cover_image, event_date, is_published, created_at, updated_at, deleted_at |
| `gallery_images` | id, gallery_id, image_path, caption, sort_order, created_at, updated_at |
| `guides` | id, title, description, url, sort_order, is_active, created_at, updated_at, deleted_at |
| `media` | id, path, name, mime, size, created_at, updated_at |
| `news` | id, category_id, author_id, title, slug, excerpt, content, thumbnail, featured_image, image_caption, seo_title, meta_description, status, is_featured, published_at, created_at, updated_at, deleted_at, video_url |
| `news_categories` | id, name, slug, description, is_active, created_at, updated_at |
| `organizational_positions` | id, parent_id, name, title, unit_name, description, photo, email, phone, sort_order, is_active, created_at, updated_at, deleted_at |
| `organizations` | id, name, slug, type, level, faculty, interest, description, activities, logo, contact, social_url, is_recruiting, is_active, created_at, updated_at, deleted_at |
| `sample_records` | id, model, record_id |
| `sample_stats` | id, metric, year, faculty, label, value, created_at, updated_at |
| `scholarships` | id, name, slug, provider, type, description, coverage, requirements, documents, open_at, close_at, official_url, recipients, is_published, created_at, updated_at, deleted_at |
| `services` | id, name, slug, icon, image, short_description, content, requirements, procedure, external_url, sort_order, is_active, created_at, updated_at, deleted_at, category, participants, contact, attachment |
| `stories` | id, title, slug, photo, body, achievement_id, has_consent, is_published, created_at, updated_at, deleted_at |
| `website_menus` | id, parent_id, label, url, route_name, sort_order, is_active, is_dropdown, created_at, updated_at, deleted_at |
| `website_settings` | id, key, value, created_at, updated_at |

## Prestasi

| Tabel | Kolom |
|---|---|
| `academic_years` | id, name, is_active, created_at, updated_at |
| `achievement_categories` | id, name, is_active, created_at, updated_at |
| `achievement_documents` | id, achievement_id, type, original_name, file_path, mime_type, file_size, uploaded_by, created_at, updated_at |
| `achievement_levels` | id, name, sort_order, created_at, updated_at |
| `achievement_members` | id, achievement_id, user_id, role, created_at, updated_at |
| `achievement_status_histories` | id, achievement_id, from_status, to_status, changed_by, note, created_at, updated_at |
| `achievement_verifications` | id, achievement_id, verifier_id, stage, decision, notes, created_at, updated_at |
| `achievements` | id, student_id, supervisor_id, category_id, level_id, academic_year_id, title, organizer, event_date, rank, description, is_group, status, published_at, created_at, updated_at, deleted_at, participant_name, nim, faculty, photo |

## PKM

| Tabel | Kolom |
|---|---|
| `lecturer_pkm_schemes` | id, lecturer_id, scheme_id, created_at, updated_at |
| `pkm_documents` | id, submission_id, type, original_name, file_path, mime_type, file_size, uploaded_by, created_at, updated_at |
| `pkm_monitoring_assignments` | id, submission_id, mentor_id, assigned_by, is_active, assigned_at, created_at, updated_at |
| `pkm_monitoring_entries` | id, submission_id, assignment_id, parent_id, created_by, assigned_to, kind, title, body, due_at, progress_percent, severity, status, completed_at, created_at, updated_at |
| `pkm_monitoring_evidence` | id, entry_id, uploaded_by, original_name, file_path, mime_type, file_size, created_at, updated_at |
| `pkm_national_submissions` | id, submission_id, external_system, external_reference, submitted_at, submitted_by, evidence_document_id, created_at, updated_at, result_status, result_announcement_date, result_evidence_document_id, result_recorded_by |
| `pkm_periods` | id, academic_year_id, name, open_at, close_at, is_active, created_at, updated_at |
| `pkm_proposal_version_documents` | id, version_id, document_id, created_at, updated_at |
| `pkm_proposal_versions` | id, submission_id, version_no, title, abstract, change_note, created_by, locked_at, created_at, updated_at |
| `pkm_review_scores` | id, review_id, criterion_id, score, comment, created_at, updated_at |
| `pkm_reviewer_assignments` | id, submission_id, reviewer_id, assigned_by, assignment_status, conflict_status, conflict_notes, conflict_declared_at, is_active, created_at, updated_at |
| `pkm_reviews` | id, assignment_id, recommendation, notes, total_score, submitted_at, locked_at, created_at, updated_at |
| `pkm_rubric_criteria` | id, period_id, code, name, description, maximum_score, sort_order, is_active, created_at, updated_at |
| `pkm_schemes` | id, code, name, description, min_members, max_members, is_active, created_at, updated_at |
| `pkm_status_histories` | id, submission_id, from_status, to_status, changed_by, note, created_at, updated_at |
| `pkm_submissions` | id, team_id, title, abstract, status, simbelmawa_recorded_at, external_result_at, created_at, updated_at |
| `pkm_supervisors` | id, team_id, lecturer_id, role, created_at, updated_at |
| `pkm_team_members` | id, team_id, user_id, role, created_at, updated_at |
| `pkm_teams` | id, period_id, scheme_id, leader_id, name, created_at, updated_at, leader_name, leader_nim, faculty, member_names, supervisor_name |
| `pkm_verifications` | id, submission_id, verifier_id, stage, decision, notes, created_at, updated_at |

## Pendaftaran lomba

| Tabel | Kolom |
|---|---|
| `budget_items` | id, competition_registration_id, name, planned, created_at, updated_at |
| `competition_registrations` | id, competition_id, user_id, title, members, file_path, status, history, created_at, updated_at, details |
| `competition_reviews` | id, competition_registration_id, reviewer_id, scores, total, notes, submitted_at, created_at, updated_at |
| `competitions` | id, name, year, level, mode, description, open_at, close_at, target, created_at, updated_at, deleted_at, program, registration_url |
| `expenses` | id, budget_item_id, amount, spent_at, file_path, verified_at, verified_by, created_at, updated_at |
| `progress_reports` | id, competition_registration_id, percent, note, file_path, created_at, updated_at |
| `recognitions` | id, competition_registration_id, request, status, response, decided_by, created_at, updated_at |
| `team_members` | id, competition_registration_id, user_id |

## Komunikasi

| Tabel | Kolom |
|---|---|
| `aspirations` | id, ticket, secret_hash, category, body, name, contact, attachment, status, reply, replied_at, created_at, updated_at |
| `live_chat_messages` | id, live_chat_id, sender, body, sources, client_id, helpful, created_at, updated_at |
| `live_chat_templates` | id, title, body, created_at, updated_at |
| `live_chats` | id, name, mode, status, closed_at, operator_read_id, visitor_read_id, created_at, updated_at |
| `notifications` | id, type, notifiable_type, notifiable_id, data, read_at, created_at, updated_at |
| `page_feedback` | id, path, helpful, created_at, updated_at |

## Akun dan log

| Tabel | Kolom |
|---|---|
| `activity_logs` | id, user_id, action, subject_type, subject_id, description, properties, ip_address, created_at, updated_at |
| `faculties` | id, code, name, created_at, updated_at |
| `lecturer_profiles` | id, user_id, nidn, faculty_id, phone, created_at, updated_at, expertise |
| `password_reset_tokens` | email, token, created_at |
| `sessions` | id, user_id, ip_address, user_agent, payload, last_activity |
| `student_profiles` | id, user_id, nim, study_program_id, entry_year, phone, created_at, updated_at |
| `study_programs` | id, faculty_id, code, name, level, created_at, updated_at |
| `users` | id, name, email, email_verified_at, password, remember_token, created_at, updated_at, role, is_active, simak_id |

## Data lama modul bimbingan (tidak dipakai, dipertahankan)

| Tabel | Kolom |
|---|---|
| `conversation_participants` | id, conversation_id, user_id, joined_at, last_read_at, created_at, updated_at |
| `conversations` | id, type, title, is_group, context_type, context_id, status, created_by, created_at, updated_at |
| `guidance_sessions` | id, student_id, lecturer_id, pkm_team_id, topic, agenda, mode, location, proposed_at, scheduled_at, status, lecturer_note, result_notes, next_steps, decided_at, completed_at, created_at, updated_at |
| `message_attachments` | id, message_id, original_name, file_path, mime_type, file_size, created_at, updated_at |
| `messages` | id, conversation_id, sender_id, body, sent_at, edited_at, created_at, updated_at |

## Kerangka Laravel

| Tabel | Kolom |
|---|---|
| `cache` | key, value, expiration |
| `cache_locks` | key, owner, expiration |
| `failed_jobs` | id, uuid, connection, queue, payload, exception, failed_at |
| `job_batches` | id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at |
| `jobs` | id, queue, payload, attempts, reserved_at, available_at, created_at |
| `migrations` | id, migration, batch |
