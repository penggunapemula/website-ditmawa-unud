CREATE DATABASE IF NOT EXISTS `db_kemahasiswaan`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_kemahasiswaan`;

SET NAMES utf8mb4;

CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `role` VARCHAR(255) NOT NULL DEFAULT 'mahasiswa',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    KEY `users_role_index` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`name`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`)
VALUES (
    'Operator Direktorat',
    'operator_direktorat@unud.ac.id',
    '$2y$10$HMqBx9BIwvMndcK79mxCtO1VsSe4IE6ZK6L7eTIDY5kl9lLdRJUi6',
    'admin',
    1,
    CURRENT_TIMESTAMP,
    CURRENT_TIMESTAMP
);

CREATE TABLE `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
    `id` VARCHAR(255) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(255) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL DEFAULT NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
    `id` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `total_jobs` INT NOT NULL,
    `pending_jobs` INT NOT NULL,
    `failed_jobs` INT NOT NULL,
    `failed_job_ids` LONGTEXT NOT NULL,
    `options` MEDIUMTEXT NULL,
    `cancelled_at` INT NULL DEFAULT NULL,
    `created_at` INT NOT NULL,
    `finished_at` INT NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(255) NOT NULL,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `faculties` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `faculties_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `academic_years` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `academic_years_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `study_programs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `faculty_id` BIGINT UNSIGNED NOT NULL,
    `code` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `level` VARCHAR(10) NOT NULL DEFAULT 'S1',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `study_programs_code_unique` (`code`),
    KEY `study_programs_faculty_id_foreign` (`faculty_id`),
    CONSTRAINT `study_programs_faculty_id_foreign`
        FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `student_profiles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `nim` VARCHAR(255) NOT NULL,
    `study_program_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `entry_year` SMALLINT UNSIGNED NULL DEFAULT NULL,
    `phone` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `student_profiles_user_id_unique` (`user_id`),
    UNIQUE KEY `student_profiles_nim_unique` (`nim`),
    KEY `student_profiles_study_program_id_foreign` (`study_program_id`),
    CONSTRAINT `student_profiles_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `student_profiles_study_program_id_foreign`
        FOREIGN KEY (`study_program_id`) REFERENCES `study_programs` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `lecturer_profiles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `nidn` VARCHAR(255) NULL DEFAULT NULL,
    `faculty_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `phone` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `lecturer_profiles_user_id_unique` (`user_id`),
    UNIQUE KEY `lecturer_profiles_nidn_unique` (`nidn`),
    KEY `lecturer_profiles_faculty_id_foreign` (`faculty_id`),
    CONSTRAINT `lecturer_profiles_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `lecturer_profiles_faculty_id_foreign`
        FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `achievement_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `achievement_categories_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `achievement_levels` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `sort_order` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `achievement_levels_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `achievements` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `student_id` BIGINT UNSIGNED NOT NULL,
    `supervisor_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `level_id` BIGINT UNSIGNED NOT NULL,
    `academic_year_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `title` VARCHAR(255) NOT NULL,
    `organizer` VARCHAR(255) NOT NULL,
    `event_date` DATE NOT NULL,
    `rank` VARCHAR(255) NULL DEFAULT NULL,
    `description` TEXT NULL,
    `is_group` TINYINT(1) NOT NULL DEFAULT 0,
    `status` VARCHAR(255) NOT NULL DEFAULT 'draft',
    `published_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `achievements_student_id_foreign` (`student_id`),
    KEY `achievements_supervisor_id_foreign` (`supervisor_id`),
    KEY `achievements_category_id_foreign` (`category_id`),
    KEY `achievements_level_id_foreign` (`level_id`),
    KEY `achievements_academic_year_id_foreign` (`academic_year_id`),
    KEY `achievements_status_index` (`status`),
    KEY `achievements_published_at_index` (`published_at`),
    CONSTRAINT `achievements_student_id_foreign`
        FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `achievements_supervisor_id_foreign`
        FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `achievements_category_id_foreign`
        FOREIGN KEY (`category_id`) REFERENCES `achievement_categories` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `achievements_level_id_foreign`
        FOREIGN KEY (`level_id`) REFERENCES `achievement_levels` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `achievements_academic_year_id_foreign`
        FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `achievement_members` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `achievement_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `role` VARCHAR(255) NOT NULL DEFAULT 'anggota',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `achievement_members_achievement_id_user_id_unique` (`achievement_id`, `user_id`),
    KEY `achievement_members_user_id_foreign` (`user_id`),
    CONSTRAINT `achievement_members_achievement_id_foreign`
        FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`id`) ON DELETE CASCADE,
    CONSTRAINT `achievement_members_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `achievement_documents` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `achievement_id` BIGINT UNSIGNED NOT NULL,
    `type` VARCHAR(255) NOT NULL DEFAULT 'sertifikat',
    `original_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `mime_type` VARCHAR(255) NULL DEFAULT NULL,
    `file_size` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `uploaded_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `achievement_documents_achievement_id_foreign` (`achievement_id`),
    KEY `achievement_documents_uploaded_by_foreign` (`uploaded_by`),
    CONSTRAINT `achievement_documents_achievement_id_foreign`
        FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`id`) ON DELETE CASCADE,
    CONSTRAINT `achievement_documents_uploaded_by_foreign`
        FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `achievement_verifications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `achievement_id` BIGINT UNSIGNED NOT NULL,
    `verifier_id` BIGINT UNSIGNED NOT NULL,
    `stage` VARCHAR(255) NOT NULL,
    `decision` VARCHAR(255) NOT NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `achievement_verifications_verifier_id_foreign` (`verifier_id`),
    KEY `achievement_verifications_achievement_id_stage_index` (`achievement_id`, `stage`),
    CONSTRAINT `achievement_verifications_achievement_id_foreign`
        FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`id`) ON DELETE CASCADE,
    CONSTRAINT `achievement_verifications_verifier_id_foreign`
        FOREIGN KEY (`verifier_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `achievement_status_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `achievement_id` BIGINT UNSIGNED NOT NULL,
    `from_status` VARCHAR(255) NULL DEFAULT NULL,
    `to_status` VARCHAR(255) NOT NULL,
    `changed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `note` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `achievement_status_histories_achievement_id_foreign` (`achievement_id`),
    KEY `achievement_status_histories_changed_by_foreign` (`changed_by`),
    CONSTRAINT `achievement_status_histories_achievement_id_foreign`
        FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`id`) ON DELETE CASCADE,
    CONSTRAINT `achievement_status_histories_changed_by_foreign`
        FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_schemes` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(255) NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `min_members` TINYINT UNSIGNED NOT NULL DEFAULT 3,
    `max_members` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `pkm_schemes_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_periods` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `academic_year_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `name` VARCHAR(255) NOT NULL,
    `open_at` TIMESTAMP NOT NULL,
    `close_at` TIMESTAMP NOT NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `pkm_periods_academic_year_id_foreign` (`academic_year_id`),
    CONSTRAINT `pkm_periods_academic_year_id_foreign`
        FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_teams` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `period_id` BIGINT UNSIGNED NOT NULL,
    `scheme_id` BIGINT UNSIGNED NOT NULL,
    `leader_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `pkm_teams_period_id_foreign` (`period_id`),
    KEY `pkm_teams_scheme_id_foreign` (`scheme_id`),
    KEY `pkm_teams_leader_id_foreign` (`leader_id`),
    CONSTRAINT `pkm_teams_period_id_foreign`
        FOREIGN KEY (`period_id`) REFERENCES `pkm_periods` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `pkm_teams_scheme_id_foreign`
        FOREIGN KEY (`scheme_id`) REFERENCES `pkm_schemes` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `pkm_teams_leader_id_foreign`
        FOREIGN KEY (`leader_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_team_members` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `team_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `role` VARCHAR(255) NOT NULL DEFAULT 'anggota',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `pkm_team_members_team_id_user_id_unique` (`team_id`, `user_id`),
    KEY `pkm_team_members_user_id_foreign` (`user_id`),
    CONSTRAINT `pkm_team_members_team_id_foreign`
        FOREIGN KEY (`team_id`) REFERENCES `pkm_teams` (`id`) ON DELETE CASCADE,
    CONSTRAINT `pkm_team_members_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_supervisors` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `team_id` BIGINT UNSIGNED NOT NULL,
    `lecturer_id` BIGINT UNSIGNED NOT NULL,
    `role` VARCHAR(255) NOT NULL DEFAULT 'pembimbing',
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `pkm_supervisors_team_id_lecturer_id_unique` (`team_id`, `lecturer_id`),
    KEY `pkm_supervisors_lecturer_id_foreign` (`lecturer_id`),
    CONSTRAINT `pkm_supervisors_team_id_foreign`
        FOREIGN KEY (`team_id`) REFERENCES `pkm_teams` (`id`) ON DELETE CASCADE,
    CONSTRAINT `pkm_supervisors_lecturer_id_foreign`
        FOREIGN KEY (`lecturer_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_submissions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `team_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `abstract` TEXT NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'draft',
    `simbelmawa_recorded_at` TIMESTAMP NULL DEFAULT NULL,
    `external_result_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `pkm_submissions_team_id_unique` (`team_id`),
    KEY `pkm_submissions_status_index` (`status`),
    CONSTRAINT `pkm_submissions_team_id_foreign`
        FOREIGN KEY (`team_id`) REFERENCES `pkm_teams` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_documents` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `submission_id` BIGINT UNSIGNED NOT NULL,
    `type` VARCHAR(255) NOT NULL DEFAULT 'proposal',
    `original_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `mime_type` VARCHAR(255) NULL DEFAULT NULL,
    `file_size` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `uploaded_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `pkm_documents_submission_id_foreign` (`submission_id`),
    KEY `pkm_documents_uploaded_by_foreign` (`uploaded_by`),
    CONSTRAINT `pkm_documents_submission_id_foreign`
        FOREIGN KEY (`submission_id`) REFERENCES `pkm_submissions` (`id`) ON DELETE CASCADE,
    CONSTRAINT `pkm_documents_uploaded_by_foreign`
        FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_verifications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `submission_id` BIGINT UNSIGNED NOT NULL,
    `verifier_id` BIGINT UNSIGNED NOT NULL,
    `stage` VARCHAR(255) NOT NULL,
    `decision` VARCHAR(255) NOT NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `pkm_verifications_submission_id_foreign` (`submission_id`),
    KEY `pkm_verifications_verifier_id_foreign` (`verifier_id`),
    CONSTRAINT `pkm_verifications_submission_id_foreign`
        FOREIGN KEY (`submission_id`) REFERENCES `pkm_submissions` (`id`) ON DELETE CASCADE,
    CONSTRAINT `pkm_verifications_verifier_id_foreign`
        FOREIGN KEY (`verifier_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `pkm_status_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `submission_id` BIGINT UNSIGNED NOT NULL,
    `from_status` VARCHAR(255) NULL DEFAULT NULL,
    `to_status` VARCHAR(255) NOT NULL,
    `changed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `note` TEXT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `pkm_status_histories_submission_id_foreign` (`submission_id`),
    KEY `pkm_status_histories_changed_by_foreign` (`changed_by`),
    CONSTRAINT `pkm_status_histories_submission_id_foreign`
        FOREIGN KEY (`submission_id`) REFERENCES `pkm_submissions` (`id`) ON DELETE CASCADE,
    CONSTRAINT `pkm_status_histories_changed_by_foreign`
        FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `conversations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `type` VARCHAR(255) NOT NULL,
    `title` VARCHAR(255) NULL DEFAULT NULL,
    `is_group` TINYINT(1) NOT NULL DEFAULT 0,
    `context_type` VARCHAR(255) NULL DEFAULT NULL,
    `context_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `status` VARCHAR(255) NOT NULL DEFAULT 'active',
    `created_by` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `conversations_type_index` (`type`),
    KEY `conversations_status_index` (`status`),
    KEY `conversations_context_type_context_id_index` (`context_type`, `context_id`),
    KEY `conversations_created_by_foreign` (`created_by`),
    CONSTRAINT `conversations_created_by_foreign`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `conversation_participants` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `conversation_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `joined_at` TIMESTAMP NULL DEFAULT NULL,
    `last_read_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `conversation_participants_conversation_id_user_id_unique` (`conversation_id`, `user_id`),
    KEY `conversation_participants_user_id_foreign` (`user_id`),
    CONSTRAINT `conversation_participants_conversation_id_foreign`
        FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
    CONSTRAINT `conversation_participants_user_id_foreign`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `messages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `conversation_id` BIGINT UNSIGNED NOT NULL,
    `sender_id` BIGINT UNSIGNED NOT NULL,
    `body` TEXT NULL,
    `sent_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `edited_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `messages_conversation_id_id_index` (`conversation_id`, `id`),
    KEY `messages_sender_id_foreign` (`sender_id`),
    CONSTRAINT `messages_conversation_id_foreign`
        FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
    CONSTRAINT `messages_sender_id_foreign`
        FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `message_attachments` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `message_id` BIGINT UNSIGNED NOT NULL,
    `original_name` VARCHAR(255) NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `mime_type` VARCHAR(255) NULL DEFAULT NULL,
    `file_size` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `message_attachments_message_id_foreign` (`message_id`),
    CONSTRAINT `message_attachments_message_id_foreign`
        FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
    `id` CHAR(36) NOT NULL,
    `type` VARCHAR(255) NOT NULL,
    `notifiable_type` VARCHAR(255) NOT NULL,
    `notifiable_id` BIGINT UNSIGNED NOT NULL,
    `data` TEXT NOT NULL,
    `read_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`, `notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Catat migration yang skemanya dibuat oleh file SQL ini agar artisan tidak
-- menjalankan ulang CREATE TABLE dan berbenturan dengan tabel yang sudah ada.
INSERT INTO `migrations` (`migration`, `batch`) VALUES
    ('0001_01_01_000000_create_users_table', 1),
    ('0001_01_01_000001_create_cache_table', 1),
    ('0001_01_01_000002_create_jobs_table', 1),
    ('2026_01_01_000001_add_role_to_users_table', 2),
    ('2026_01_01_000002_create_faculties_table', 2),
    ('2026_01_01_000003_create_study_programs_table', 2),
    ('2026_01_01_000004_create_academic_years_table', 2),
    ('2026_01_01_000005_create_student_profiles_table', 2),
    ('2026_01_01_000006_create_lecturer_profiles_table', 2),
    ('2026_01_01_000007_create_achievement_categories_table', 2),
    ('2026_01_01_000008_create_achievement_levels_table', 2),
    ('2026_01_01_000009_create_achievements_table', 2),
    ('2026_01_01_000010_create_achievement_members_table', 2),
    ('2026_01_01_000011_create_achievement_documents_table', 2),
    ('2026_01_01_000012_create_achievement_verifications_table', 2),
    ('2026_01_01_000013_create_achievement_status_histories_table', 2),
    ('2026_01_01_000014_create_pkm_schemes_table', 2),
    ('2026_01_01_000015_create_pkm_periods_table', 2),
    ('2026_01_01_000016_create_pkm_teams_table', 2),
    ('2026_01_01_000017_create_pkm_team_members_table', 2),
    ('2026_01_01_000018_create_pkm_supervisors_table', 2),
    ('2026_01_01_000019_create_pkm_submissions_table', 2),
    ('2026_01_01_000020_create_pkm_documents_table', 2),
    ('2026_01_01_000021_create_pkm_verifications_table', 2),
    ('2026_01_01_000022_create_pkm_status_histories_table', 2),
    ('2026_01_01_000023_create_conversations_table', 2),
    ('2026_01_01_000024_create_conversation_participants_table', 2),
    ('2026_01_01_000025_create_messages_table', 2),
    ('2026_01_01_000026_create_message_attachments_table', 2),
    ('2026_01_01_000027_create_notifications_table', 2);
