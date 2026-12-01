-- Afrosoft Holdings Redesign & CMS MySQL Schema
-- Engine: InnoDB | Charset: utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('Super Admin', 'Editor', 'HR Manager') NOT NULL DEFAULT 'Super Admin',
  `avatar_initials` VARCHAR(4) NOT NULL DEFAULT 'AF',
  `last_login_at` DATETIME NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key` VARCHAR(100) PRIMARY KEY,
  `setting_value` TEXT NULL,
  `setting_group` VARCHAR(60) NOT NULL DEFAULT 'general',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hero_slides` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `kicker` VARCHAR(120) NOT NULL,
  `title` VARCHAR(220) NOT NULL,
  `subtitle` TEXT NOT NULL,
  `primary_cta_label` VARCHAR(80) NOT NULL DEFAULT 'Discover Tomorrow',
  `primary_cta_url` VARCHAR(255) NOT NULL DEFAULT '#flagship-solutions',
  `secondary_cta_label` VARCHAR(80) NULL,
  `secondary_cta_url` VARCHAR(255) NULL,
  `telemetry_label` VARCHAR(100) NULL,
  `telemetry_value` VARCHAR(60) NULL,
  `sort_order` INT NOT NULL DEFAULT 1,
  `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `services` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `code` VARCHAR(16) NOT NULL,
  `title` VARCHAR(140) NOT NULL,
  `tagline` VARCHAR(220) NOT NULL,
  `description` TEXT NOT NULL,
  `icon` VARCHAR(50) NOT NULL DEFAULT 'cpu',
  `category` ENUM('pillar', 'flagship') NOT NULL DEFAULT 'pillar',
  `cta_label` VARCHAR(80) NULL,
  `cta_url` VARCHAR(255) NULL,
  `secondary_cta_label` VARCHAR(80) NULL,
  `secondary_cta_url` VARCHAR(255) NULL,
  `specs_json` TEXT NULL,
  `sort_order` INT NOT NULL DEFAULT 1,
  `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(190) NOT NULL UNIQUE,
  `category` VARCHAR(80) NOT NULL,
  `summary` TEXT NOT NULL,
  `architecture_notes` TEXT NULL,
  `tech_stack` VARCHAR(255) NULL,
  `sector` VARCHAR(100) NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `cta_label` VARCHAR(80) NULL,
  `cta_url` VARCHAR(255) NULL,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT NOT NULL DEFAULT 1,
  `status` ENUM('published', 'draft', 'archived') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `team_members` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(140) NOT NULL,
  `role` VARCHAR(140) NOT NULL,
  `department` VARCHAR(80) NOT NULL DEFAULT 'Engineering',
  `location` VARCHAR(100) NOT NULL DEFAULT 'Harare, Zimbabwe',
  `bio` TEXT NULL,
  `photo_url` VARCHAR(255) NOT NULL,
  `linkedin_url` VARCHAR(255) NULL,
  `work_type` ENUM('Full Time', 'Leadership', 'Contract') NOT NULL DEFAULT 'Full Time',
  `sort_order` INT NOT NULL DEFAULT 1,
  `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accolades` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `awarding_body` VARCHAR(220) NOT NULL,
  `year` SMALLINT UNSIGNED NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'ICT Excellence',
  `sort_order` INT NOT NULL DEFAULT 1,
  `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `careers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(180) NOT NULL,
  `department` VARCHAR(80) NOT NULL DEFAULT 'Engineering',
  `location` VARCHAR(120) NOT NULL DEFAULT 'Harare, Zimbabwe',
  `employment_type` ENUM('Full Time', 'Contract', 'Internship') NOT NULL DEFAULT 'Full Time',
  `discipline` ENUM('Back-end', 'Front-end', 'Mobile', 'Full-stack', 'Business & Sales', 'Infrastructure') NOT NULL DEFAULT 'Back-end',
  `summary` TEXT NOT NULL,
  `requirements` TEXT NOT NULL,
  `how_to_apply` TEXT NOT NULL,
  `closing_date` DATE NULL,
  `status` ENUM('open', 'closed', 'draft') NOT NULL DEFAULT 'open',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_applications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `career_id` INT UNSIGNED NOT NULL,
  `applicant_name` VARCHAR(140) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(60) NULL,
  `portfolio_url` VARCHAR(255) NULL,
  `cover_letter` TEXT NOT NULL,
  `status` ENUM('new', 'reviewing', 'shortlisted', 'rejected') NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_app_career` FOREIGN KEY (`career_id`) REFERENCES `careers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `ticket_code` VARCHAR(20) NOT NULL UNIQUE,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `organization` VARCHAR(160) NULL,
  `subject` VARCHAR(180) NOT NULL DEFAULT 'General Inquiry',
  `message` TEXT NOT NULL,
  `priority` ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'Medium',
  `status` ENUM('New', 'In Review', 'In Progress', 'Resolved') NOT NULL DEFAULT 'New',
  `assigned_to` VARCHAR(120) NULL DEFAULT 'Engineering Desk',
  `internal_notes` TEXT NULL,
  `source_page` VARCHAR(60) NOT NULL DEFAULT 'home',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inquiry_notes` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `inquiry_id` INT UNSIGNED NOT NULL,
  `author_name` VARCHAR(120) NOT NULL,
  `note_type` ENUM('reply', 'note', 'status_change') NOT NULL DEFAULT 'note',
  `body` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_note_inquiry` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `page_sections` (
  `section_key` VARCHAR(100) PRIMARY KEY,
  `page_slug` VARCHAR(60) NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `meta_json` TEXT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `actor` VARCHAR(120) NOT NULL DEFAULT 'System',
  `action_title` VARCHAR(160) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `category` ENUM('content', 'inquiry', 'career', 'system', 'security') NOT NULL DEFAULT 'content',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
