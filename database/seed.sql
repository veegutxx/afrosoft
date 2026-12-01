-- ============================================================================
-- Afrosoft Holdings — Complete MySQL Schema & Seed SQL
-- Ready for phpMyAdmin Import (MAMP / XAMPP / WAMP / MySQL 5.7+ / 8.x / MariaDB)
-- Default CMS Admin Login: admin@afrosoft.co.zw / Afrosoft@2026
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Select your target database (e.g. `inungutech_afrosoft` on cPanel or `afrosoft` on MAMP) in phpMyAdmin before importing.

-- Afrosoft Holdings Redesign & CMS MySQL Schema
-- Engine: InnoDB | Charset: utf8mb4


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


-- ============================================================================
-- SEED DATA
-- ============================================================================

DELETE FROM `activity_logs`;
DELETE FROM `page_sections`;
DELETE FROM `inquiry_notes`;
DELETE FROM `inquiries`;
DELETE FROM `job_applications`;
DELETE FROM `careers`;
DELETE FROM `accolades`;
DELETE FROM `team_members`;
DELETE FROM `projects`;
DELETE FROM `services`;
DELETE FROM `hero_slides`;
DELETE FROM `site_settings`;
DELETE FROM `admin_users`;

ALTER TABLE `activity_logs` AUTO_INCREMENT = 1;
ALTER TABLE `inquiry_notes` AUTO_INCREMENT = 1;
ALTER TABLE `inquiries` AUTO_INCREMENT = 1;
ALTER TABLE `job_applications` AUTO_INCREMENT = 1;
ALTER TABLE `careers` AUTO_INCREMENT = 1;
ALTER TABLE `accolades` AUTO_INCREMENT = 1;
ALTER TABLE `team_members` AUTO_INCREMENT = 1;
ALTER TABLE `projects` AUTO_INCREMENT = 1;
ALTER TABLE `services` AUTO_INCREMENT = 1;
ALTER TABLE `hero_slides` AUTO_INCREMENT = 1;
ALTER TABLE `admin_users` AUTO_INCREMENT = 1;

-- Data for table `admin_users` (1 rows)
INSERT INTO `admin_users` (`id`, `full_name`, `email`, `password_hash`, `role`, `avatar_initials`, `last_login_at`, `created_at`, `updated_at`) VALUES
  (1, 'Afrosoft Administrator', 'admin@afrosoft.co.zw', '$2y$10$bB0.wNAE1I2Ml7Sgwr0lpu31MBAuCtC4p.4shoqLIf0LJnbsWFN1G', 'Super Admin', 'AF', NULL, '2026-12-01 04:04:06', '2026-12-01 04:04:06');

-- Data for table `site_settings` (25 rows)
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`, `updated_at`) VALUES
  ('agromall_url', 'https://agromall.vas.co.zw/', 'links', '2026-12-01 04:04:06'),
  ('contact_address', '3rd Floor, Beverly Court, Corner Nelson Mandela Ave. & Simon Muzenda St, Harare, Zimbabwe', 'contact', '2026-12-01 04:04:06'),
  ('contact_email', 'info@afrosoft.co.zw', 'contact', '2026-12-01 04:04:06'),
  ('contact_phone', '+263 242 796 941', 'contact', '2026-12-01 04:04:06'),
  ('content_version', '1796097846', 'system', '2026-12-01 04:04:06'),
  ('ems_url', 'https://www.enterprisemessaging.co.zw/', 'links', '2026-12-01 04:04:06'),
  ('enterprise_systems', '12+', 'metrics', '2026-12-01 04:04:06'),
  ('founded_year', '1999', 'metrics', '2026-12-01 04:04:06'),
  ('hr_email', 'hr@afrosoft.co.zw', 'contact', '2026-12-01 04:04:06'),
  ('instapay_biller_url', 'https://instapayweb.vas.co.zw/Account/Register.aspx', 'links', '2026-12-01 04:04:06'),
  ('instapay_play_url', 'https://play.google.com/store/apps/details?id=zw.co.afrosoft.instapayapp', 'links', '2026-12-01 04:04:06'),
  ('instapay_url', 'https://instapayweb.vas.co.zw', 'links', '2026-12-01 04:04:06'),
  ('iso_standard', 'ISO 9001', 'metrics', '2026-12-01 04:04:06'),
  ('office_hours', 'Mon – Fri: 08:00 – 17:00 CAT', 'contact', '2026-12-01 04:04:06'),
  ('regional_countries', '3', 'metrics', '2026-12-01 04:04:06'),
  ('regional_offices', 'Harare (Zimbabwe HQ) · Lusaka (Zambia) · Dar es Salaam (Breakthrough Technologies Africa, Tanzania)', 'contact', '2026-12-01 04:04:06'),
  ('site_description', 'Afrosoft Holdings is an ISO 9001 certified software engineering and enterprise technology provider established in 1999, delivering mission-critical banking, e-government, payment, and messaging platforms across Sub-Saharan Africa.', 'general', '2026-12-01 04:04:06'),
  ('site_name', 'Afrosoft Holdings', 'general', '2026-12-01 04:04:06'),
  ('site_tagline', 'The Home of Software Solutions — Software for Africa', 'general', '2026-12-01 04:04:06'),
  ('social_facebook', 'https://facebook.com/afrosoftzimbabwe/', 'social', '2026-12-01 04:04:06'),
  ('social_instagram', 'https://www.instagram.com/afrosoftholdings/', 'social', '2026-12-01 04:04:06'),
  ('social_linkedin', 'https://www.linkedin.com/company/1379582/', 'social', '2026-12-01 04:04:06'),
  ('social_twitter', 'https://twitter.com/afrosoftH', 'social', '2026-12-01 04:04:06'),
  ('social_youtube', 'https://youtube.com/channel/UCjDMqDPyzFkk6Nb03eSebIw', 'social', '2026-12-01 04:04:06'),
  ('years_experience', '25+', 'metrics', '2026-12-01 04:04:06');

-- Data for table `hero_slides` (4 rows)
INSERT INTO `hero_slides` (`id`, `kicker`, `title`, `subtitle`, `primary_cta_label`, `primary_cta_url`, `secondary_cta_label`, `secondary_cta_url`, `telemetry_label`, `telemetry_value`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
  (1, '01 // SOFTWARE FOR AFRICA · EST. 1999', 'The Home of Enterprise Software Solutions', 'Since 1999, Afrosoft Holdings has architected mission-critical software, core financial platforms, e-government systems, and high-throughput messaging infrastructure powering institutions across Sub-Saharan Africa.', 'Discover Tomorrow', '#flagship-solutions', 'Explore Our Work', '/our-work/', 'CERTIFICATION', 'ISO 9001 QMS', 1, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (2, '02 // FINTECH & PAYMENT SWITCHING', 'Instapay: Unified Payment Infrastructure', 'Built for billers, banks, and everyday consumers — settle invoices, utilities, and merchant transactions seamlessly across local and global payment rails with real-time reconciliation.', 'Launch Instapay', 'https://instapayweb.vas.co.zw', 'Apply as a Biller', 'https://instapayweb.vas.co.zw/Account/Register.aspx', 'TRANSACTION LAYER', 'Multi-Channel Rails', 2, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (3, '03 // CARRIER-GRADE TELECOM VAS', 'Enterprise Messaging & Bulk SMS at Scale', 'Direct MNO connectivity with a secure, multi-access online portal. Deliver transactional OTPs, banking alerts, and enterprise broadcasts reliably to millions across Africa.', 'Visit Messaging Portal', 'https://www.enterprisemessaging.co.zw/', 'Request Integration', '/contact/', 'DELIVERY ENGINE', '99.9% Carrier SLA', 3, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (4, '04 // E-GOVERNMENT & DIGITAL TRANSFORMATION', 'Systems Engineered for National Scale', 'From the Zimbabwe Online Integrated Immigration System and Parks & Wildlife Revenue Collection to Core Banking and Business Intelligence — resilient engineering tailored for Africa.', 'View Case Systems', '/our-work/', 'Meet Our Engineers', '/our-team/', 'REGIONAL FOOTPRINT', 'ZW · ZM · TZ', 4, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06');

-- Data for table `services` (8 rows)
INSERT INTO `services` (`id`, `code`, `title`, `tagline`, `description`, `icon`, `category`, `cta_label`, `cta_url`, `secondary_cta_label`, `secondary_cta_url`, `specs_json`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
  (1, '01', 'Software Development', 'Custom Enterprise & E-Government Engineering', 'Full-lifecycle architecture, custom web, mobile, and backend engineering built for statutory bodies, financial institutions, and high-growth enterprises across Africa.', 'code-2', 'pillar', 'See Our Work', '/our-work/', NULL, NULL, '[\"Java \\/ Spring Boot\",\".NET & PHP\",\"Microservices & APIs\",\"ISO 9001 SDLC\"]', 1, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (2, '02', 'Payment Solutions', 'Bill Settlement, Switching & Core Fintech', 'End-to-end payment gateways, Instapay billing ecosystems, ISO 8583 switching, and multi-channel settlement platforms connecting local and international payment instruments.', 'credit-card', 'pillar', 'Explore Instapay', 'https://instapayweb.vas.co.zw', 'Apply to be a Biller', 'https://instapayweb.vas.co.zw/Account/Register.aspx', '[\"Multi-Channel Billing\",\"Real-Time Settlement\",\"Biller Portal API\",\"Android & Web\"]', 2, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (3, '03', 'Enterprise Messaging', 'Carrier-Grade Bulk SMS & Mobile VAS', 'High-throughput enterprise messaging infrastructure built for Mobile Network Operators, banks, and corporates with secure multi-access management portals.', 'radio', 'pillar', 'Visit EMS Portal', 'https://www.enterprisemessaging.co.zw/', NULL, NULL, '[\"SMPP \\/ REST APIs\",\"Multi-User Portal\",\"MNO Direct Routes\",\"Delivery Analytics\"]', 3, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (4, '04', 'Business Intelligence', 'Actionable Data Warehousing & Analytics', 'Transform operational records into executive dashboards, automated regulatory reporting, and predictive decision support for strategic and tactical leadership.', 'bar-chart-3', 'pillar', 'Discuss BI Architecture', '/contact/', NULL, NULL, '[\"ETL Pipelines\",\"Executive Dashboards\",\"Regulatory Reporting\",\"Real-Time KPIs\"]', 4, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (5, '05', 'Resource Outsourcing', 'Dedicated Senior Engineering Squads', 'Augment your delivery capacity with vetted Afrosoft software engineers, QA automation specialists, systems architects, infrastructure leads, and project managers.', 'users', 'pillar', 'Request Talent', '/contact/', NULL, NULL, '[\"Dedicated Engineers\",\"QA & Testing\",\"Cloud & Infrastructure\",\"Agile PM Delivery\"]', 5, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (6, 'FL-01', 'Bulk SMS Services', 'We get your message out to everyone!', 'Our cost-effective Enterprise Messaging System is remarkably secure and features a multi-access online portal to manage campaigns, transactional alerts, and API-driven messaging across Africa.', 'message-square-code', 'flagship', 'Visit Site', 'https://www.enterprisemessaging.co.zw/', 'Request Rate Card', '/contact/', '[\"Multi-Access Online Portal\",\"High-Throughput MNO Routing\",\"Encrypted API & Webhooks\",\"Scheduled & Transactional SMS\"]', 6, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (7, 'FL-02', 'Instapay', 'Unified Billing & Payment Settlement', 'Instapay is a payment solution for businesses that want to bill clients and for individuals that seek to settle payments via all payment channels — local and global.', 'wallet', 'flagship', 'Google Play', 'https://play.google.com/store/apps/details?id=zw.co.afrosoft.instapayapp', 'Apply to be a Biller', 'https://instapayweb.vas.co.zw/Account/Register.aspx', '[\"Local & Global Payment Channels\",\"Automated Biller Reconciliation\",\"Mobile & Web Checkout\",\"Instant Receipting\"]', 7, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (8, 'FL-03', 'Enterprise Systems', 'Software solutions just for you!', 'Afrosoft has developed and implemented mission-critical software solutions for banks, pension funds, medical aid societies, governments, and statutory organizations across Africa.', 'layers', 'flagship', 'See Our Work', '/our-work/', 'Book Architecture Review', '/contact/', '[\"E-Government & Border Systems\",\"Core Banking & Microfinance\",\"Pensions & Health Insurance\",\"Custom Enterprise Integrations\"]', 8, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06');

-- Data for table `projects` (12 rows)
INSERT INTO `projects` (`id`, `title`, `slug`, `category`, `summary`, `architecture_notes`, `tech_stack`, `sector`, `image_url`, `cta_label`, `cta_url`, `featured`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
  (1, 'Online Integrated Immigration System', 'online-integrated-immigration-system', 'E-Government', 'This product offers e-government and enterprise solutions. We are the provider of The Zimbabwe Immigration System and The Parks & Wildlife Revenue Collection system.', 'High-availability national border control and revenue collection architecture featuring biometric verification workflows, multi-port synchronization, and auditable treasury reporting.', 'Java, Spring Boot, Oracle/MySQL, REST APIs, Biometric SDK', 'Public Sector & National Infrastructure', '/assets/images/portfolio/project-1.jpg', NULL, NULL, 1, 1, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (2, 'Enterprise Messaging & MNO VAS', 'enterprise-messaging-mno-vas', 'Telecom & Messaging', 'Afrosoft is a mobile solutions provider for Mobile Network Operators across the African continent, delivering resilient bulk SMS, USSD, and value-added messaging platforms.', 'Carrier-grade SMPP gateway with intelligent failover routing, multi-tenant enterprise portals, delivery receipts, and real-time throughput telemetry.', 'Java, SMPP, RabbitMQ, Redis, REST APIs', 'Telecommunications & Enterprise', '/assets/images/portfolio/project-2.jpg', 'Visit Messaging Portal', 'https://www.enterprisemessaging.co.zw/', 1, 2, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (3, 'IT Resource Outsourcing', 'resource-outsource', 'Enterprise Services', 'Afrosoft provides dedicated engineering resources to clients that require specialized expertise in software development, automated testing, infrastructure engineering, and project management.', 'Embedded cross-functional delivery teams operating under ISO 9001 quality governance, agile sprint cadences, and strict SLA adherence.', 'Java, .NET, PHP, React, Angular, DevOps, QA Automation', 'Cross-Industry Enterprise', '/assets/images/portfolio/project-3.jpg', NULL, NULL, 0, 3, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (4, 'Core Banking System', 'core-banking-system', 'Financial Services', 'Our software provides product definition, transaction processing, general ledger automation, and complete banking operations for commercial, retail, and microfinance banks.', 'ACID-compliant double-entry ledger engine with configurable financial products, multi-currency support, ISO 8583 channel connectors, and RBZ regulatory reporting.', 'Java EE, PostgreSQL, ISO 8583, Kafka, Angular', 'Banking & Financial Services', '/assets/images/portfolio/project-4.jpg', NULL, NULL, 1, 4, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (5, 'Investments Management System', 'investments-system', 'Financial Services', 'Our investments system is engineered for asset managers and financial institutions that intend to administer, value, and grow their clients’ investment portfolios with precision.', 'Automated portfolio valuation, corporate actions processing, client statement engines, and real-time asset allocation analytics.', 'Java, SQL Server, REST APIs, React, BI Reporting', 'Asset Management & Wealth', '/assets/images/portfolio/project-5.jpg', NULL, NULL, 0, 5, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (6, 'Loans Manager', 'loans-manager', 'Financial Services', 'Our Loans Manager is a world-class software application automating origination, credit scoring, disbursement, and collections within microfinance institutions to boost productivity and client service.', 'Configurable amortization schedules, arrears tracking, mobile money disbursement hooks, and automated SMS repayment reminders.', 'PHP, MySQL, Java Microservices, REST APIs', 'Microfinance & Lending', '/assets/images/portfolio/project-6.jpg', NULL, NULL, 0, 6, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (7, 'Agromall', 'agromall', 'AgriTech', 'An integrated digital commerce and supply-chain platform connecting farmers and agricultural input suppliers, backed by appropriate governance policies and legislative frameworks.', 'Digital marketplace with verified input supplier directories, farmer onboarding, order fulfillment tracking, and integrated mobile settlement.', 'PHP, MySQL, React, Instapay API, Mobile Web', 'Agriculture & Commodities', '/assets/images/portfolio/project-7.jpg', 'Go To Website', 'https://agromall.vas.co.zw/', 1, 7, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (8, 'Instapay', 'instapay', 'Financial Services', 'Afrosoft’s flagship payments solution catering for businesses billing clients alongside individual consumers settling obligations across local and global payment channels.', 'Omni-channel payment switch and biller aggregator supporting mobile wallets, cards, bank transfers, instant notifications, and merchant settlement dashboards.', 'Java, .NET, Android, REST APIs, PCI-aligned Security', 'FinTech & Payments', '/assets/images/portfolio/project-8.jpg', 'Go To Website', 'https://instapayweb.vas.co.zw', 1, 8, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (9, 'Pensions Administration System', 'pensions-administration-system', 'Financial Services', 'Our software automates end-to-end pensions administration processes within pension fund institutions, dramatically improving member service, compliance, and operational productivity.', 'Contribution reconciliation, actuarial data exports, benefit calculation engines, pensioner payroll, and self-service member portals.', 'Java, Spring Boot, Relational SQL, Angular, JasperReports', 'Pensions & Insurance', '/assets/images/portfolio/project-9.jpg', NULL, NULL, 0, 9, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (10, 'Business Intelligence & Analytics', 'business-intelligence-analytics', 'Data & BI', 'A technology-driven analytics platform leveraging automated reports, executive visuals, interactive dashboards, and deep data analysis to turn raw records into actionable strategic intelligence.', 'Automated ETL ingestion pipelines, multi-dimensional OLAP modeling, drill-down visual analytics, and scheduled board-pack generation.', 'Python, SQL Data Warehouse, PowerBI/Custom Web BI, ETL', 'Enterprise Analytics', '/assets/images/portfolio/project-10.jpg', NULL, NULL, 1, 10, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (11, 'Health Insurance Manager', 'health-insurance-manager', 'HealthTech', 'An end-to-end medical aid management software suite seamlessly integrated with claims adjudication, provider networks, member onboarding, and core financial functions.', 'Real-time biometric/card benefit validation, electronic claims switching, tariff rule engines, and automated provider remittance.', 'Java, MySQL, HL7/Claims APIs, React, Mobile Portal', 'Healthcare & Medical Aid', '/assets/images/portfolio/project-11.jpg', NULL, NULL, 0, 11, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (12, 'Complaints Management System', 'complaints-management-system', 'Enterprise Systems', 'Our enterprise case management system helps organizations capture customer inquiries, enforce SLA escalations, deliver consistent support, and resolve complaints on time.', 'Omnichannel ticket intake, automated SLA timers, escalation workflows, audit trails, and CSAT resolution analytics.', 'PHP, MySQL, AJAX, Tailwind CSS, Webhook Integrations', 'Customer Experience & Governance', '/assets/images/portfolio/project-12.jpg', NULL, NULL, 0, 12, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06');

-- Data for table `team_members` (20 rows)
INSERT INTO `team_members` (`id`, `full_name`, `role`, `department`, `location`, `bio`, `photo_url`, `linkedin_url`, `work_type`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
  (1, 'Sandra Usiku', 'Head of Business Operations', 'Leadership', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-1.jpg', NULL, 'Leadership', 1, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (2, 'Nyasha Chimowa', 'Senior Software Engineer', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-2.jpg', NULL, 'Full Time', 2, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (3, 'Tafadzwa Baloyi', 'Systems Architect', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-3.jpg', NULL, 'Full Time', 3, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (4, 'Ralph Nyoni', 'Lead Backend Engineer', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-4.jpg', NULL, 'Full Time', 4, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (5, 'Mitchel Severa', 'Quality Assurance Lead', 'Quality & Delivery', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-5.jpg', NULL, 'Full Time', 5, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (6, 'Fungai Murerekwa', 'Enterprise Solutions Manager', 'Leadership', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-6.jpg', NULL, 'Leadership', 6, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (7, 'Sean Gondo', 'Full-Stack Developer', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-7.jpg', NULL, 'Full Time', 7, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (8, 'Allan Chimangah', 'Fintech Integration Specialist', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-8.jpg', NULL, 'Full Time', 8, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (9, 'Stanley Tadzingwa', 'Infrastructure & DevOps Engineer', 'Infrastructure', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-9.jpg', NULL, 'Full Time', 9, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (10, 'Pamela Mudambo', 'Product & Delivery Manager', 'Product & Strategy', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-10.jpg', NULL, 'Full Time', 10, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (11, 'Webster Nhidza', 'Senior Systems Analyst', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-11.jpg', NULL, 'Full Time', 11, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (12, 'Ruth Moyo', 'Client Success & Accounts Lead', 'Business & Growth', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-12.jpg', NULL, 'Full Time', 12, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (13, 'Mazvita Mahari', 'UI/UX & Frontend Engineer', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-13.jpg', NULL, 'Full Time', 13, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (14, 'Poetia Mushoriwa', 'Business Intelligence Analyst', 'Data & BI', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-14.jpg', NULL, 'Full Time', 14, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (15, 'Hopewell Chaza', 'Database & Security Engineer', 'Infrastructure', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-15.jpg', NULL, 'Full Time', 15, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (16, 'Khulani Marava', 'Mobile Applications Engineer', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-16.jpg', NULL, 'Full Time', 16, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (17, 'Shahnaaz Ismail', 'Head of Partnerships & Growth', 'Leadership', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-17.jpg', NULL, 'Leadership', 17, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (18, 'Tendai Mushonga', 'Technical Director', 'Leadership', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-18.jpg', NULL, 'Leadership', 18, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (19, 'Amos Manyanye', 'Enterprise Support Lead', 'Quality & Delivery', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-19.jpg', NULL, 'Full Time', 19, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (20, 'Calvin Mapfumo', 'Senior Platform Engineer', 'Engineering', 'Harare, Zimbabwe', NULL, '/assets/images/team/member-20.jpg', NULL, 'Full Time', 20, 'active', '2026-12-01 04:04:06', '2026-12-01 04:04:06');

-- Data for table `accolades` (7 rows)
INSERT INTO `accolades` (`id`, `title`, `awarding_body`, `year`, `category`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
  (1, 'Most Trusted Brand ICT', 'Chartered Institute of Customer Relationship Management', 2018, 'Brand Trust', 1, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (2, 'Top Local Brands in ICT', 'Chartered Institute of Customer Relationship Management', 2018, 'National Recognition', 2, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (3, 'Recognition of Continental Excellence', 'Chartered Institute of Customer Relationship Management', 2017, 'Continental Impact', 3, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (4, 'Top ICT Innovative Company in Africa', 'Chartered Institute of Customer Relationship Management', 2015, 'Innovation', 4, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (5, 'Most Focused Organisation', 'Contact Centre Association in Zimbabwe', 2014, 'Operational Focus', 5, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (6, 'Consumer\'s Choice Awards', 'National ICT Achievements — Ministry of ICT Zimbabwe', 2012, 'Customer Choice', 6, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (7, 'KMFS CEO Achievers Award Zimbabwe', 'National ICT Achievements — Ministry of ICT Zimbabwe', 2010, 'Executive Leadership', 7, 'published', '2026-12-01 04:04:06', '2026-12-01 04:04:06');

-- Data for table `careers` (5 rows)
INSERT INTO `careers` (`id`, `title`, `department`, `location`, `employment_type`, `discipline`, `summary`, `requirements`, `how_to_apply`, `closing_date`, `status`, `created_at`, `updated_at`) VALUES
  (1, 'Android Developer', 'Mobile Engineering', 'Harare, Zimbabwe', 'Full Time', 'Mobile', 'We are looking for a skilled Android developer responsible for the architecture, development, and continuous maintenance of Afrosoft’s mobile fintech and enterprise applications, including Instapay.', '• 3+ years building production Android applications (Kotlin / Java).\n• Strong command of RESTful APIs, offline sync, and secure mobile payment flows.\n• Experience with Google Play release pipelines, automated testing, and performance profiling.\n• Passion for clean architecture (MVVM / Clean Architecture) and resilient African mobile UX.', 'Apply directly through our online careers portal below or send your CV to hr@afrosoft.co.zw quoting \"Android Developer\" in the subject line.', '2026-12-31', 'open', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (2, 'Java Back-End Developer', 'Core Systems Engineering', 'Harare, Zimbabwe', 'Contract', 'Back-end', 'We are seeking an experienced Java Back-End Developer to design and scale high-throughput banking, e-government, and event-driven payment switching services.', '• Strong proficiency in Java 17+, Spring Boot, JPA/Hibernate, and microservices.\n• Hands-on experience with message brokers such as Apache Kafka or RabbitMQ.\n• Deep relational database optimization skills (MySQL, PostgreSQL, Oracle).\n• Familiarity with ISO 8583 financial messaging, OAuth2/JWT security, and CI/CD pipelines.', 'Apply directly through our online careers portal below or email your CV and portfolio to hr@afrosoft.co.zw.', '2026-12-31', 'open', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (3, 'Angular Front-End Developer', 'Digital Experience Engineering', 'Harare, Zimbabwe', 'Contract', 'Front-end', 'Join our frontend engineering team building responsive, high-precision enterprise portals, financial dashboards, and self-service web applications.', '• 3+ years production experience with Angular, TypeScript, RxJS, and Tailwind CSS.\n• Proven eye for crisp enterprise UI architecture, accessibility, and state management.\n• Experience integrating real-time REST/WebSocket APIs and complex data visualizations.\n• Strong Git workflow discipline and automated unit/E2E testing skills.', 'Submit your application directly via our online form below or email hr@afrosoft.co.zw with links to live work.', '2026-12-31', 'open', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (4, 'Senior Full-Stack Engineer (PHP / MySQL)', 'Enterprise Platforms', 'Harare, Zimbabwe', 'Full Time', 'Full-stack', 'Architect and maintain custom enterprise web platforms, bespoke CMS portals, and public-sector digital workflows with strict ISO 9001 engineering quality.', '• 4+ years with modern PHP 8.x, PDO/MySQL schema design, and secure API engineering.\n• Proficiency with JavaScript, AJAX live-reload architectures, and Tailwind CSS.\n• Strong security mindset (OWASP Top 10, CSRF/XSS mitigation, prepared statements).\n• Experience mentoring junior engineers and conducting thorough code reviews.', 'Apply online using the interactive application modal or reach our talent desk at hr@afrosoft.co.zw.', '2027-01-15', 'open', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (5, 'Business Development Consultant (Fintech & GovTech)', 'Business & Growth', 'Harare, Zimbabwe', 'Full Time', 'Business & Sales', 'Together with our international technology partners, Afrosoft is expanding our digital banking, GovTech, and fintech offerings across Zimbabwe and Southern Africa.', '• Demonstrated track record closing B2B enterprise software, banking, or public-sector deals.\n• Curious about technology with ability to translate banking, GovTech, and fintech architecture into business ROI.\n• Strong executive presentation, proposal structuring, and relationship management skills.', 'Submit your application online or send your CV and deal highlight summary to hr@afrosoft.co.zw.', '2027-01-31', 'open', '2026-12-01 04:04:06', '2026-12-01 04:04:06');

-- Data for table `inquiries` (4 rows)
INSERT INTO `inquiries` (`id`, `ticket_code`, `first_name`, `last_name`, `email`, `organization`, `subject`, `message`, `priority`, `status`, `assigned_to`, `internal_notes`, `source_page`, `created_at`, `updated_at`) VALUES
  (1, 'AF-2401', 'Tariro', 'Moyo', 't.moyo@zimbank.co.zw', 'Commercial Bank ZW', 'Core Banking & ISO 8583 Integration Inquiry', 'We are evaluating an upgrade to our core transaction switching and mobile banking biller layer. Could your architecture team schedule a technical walkthrough?', 'High', 'In Review', 'Tendai Mushonga', NULL, 'contact', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (2, 'AF-2402', 'Farai', 'Ncube', 'farai@agrigrow.co.zw', 'AgriGrow Inputs Ltd', 'Agromall Supplier Onboarding', 'Interested in integrating our regional agricultural input distribution depots onto the Agromall platform with Instapay settlement.', 'Medium', 'In Progress', 'Fungai Murerekwa', NULL, 'home', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (3, 'AF-2403', 'Chipo', 'Dube', 'cdube@hararemed.co.zw', 'Harare Medical Society', 'Health Insurance Manager Demo Request', 'We would like a product demonstration of your end-to-end Health Insurance Manager and electronic claims switching modules.', 'Medium', 'New', 'Engineering Desk', NULL, 'contact', '2026-12-01 04:04:06', '2026-12-01 04:04:06'),
  (4, 'AF-2404', 'Kudakwashe', 'ZHOU', 'kzhou@finmicro.co.zm', 'Lusaka Microfinance', 'Loans Manager & Bulk SMS Bundle', 'Operating out of Lusaka and looking to deploy Afrosoft Loans Manager paired with automated Bulk SMS repayment alerts.', 'Low', 'Resolved', 'Shahnaaz Ismail', NULL, 'home', '2026-12-01 04:04:06', '2026-12-01 04:04:06');

-- Data for table `inquiry_notes` (3 rows)
INSERT INTO `inquiry_notes` (`id`, `inquiry_id`, `author_name`, `note_type`, `body`, `created_at`) VALUES
  (1, 1, 'Tendai Mushonga', 'note', 'Reviewed architecture brief — prepared Core Banking + Instapay switching blueprint for Thursday discovery call.', '2026-12-01 04:04:06'),
  (2, 1, 'Afrosoft Administrator', 'status_change', 'Updated ticket status from New to In Review and assigned to Technical Director.', '2026-12-01 04:04:06'),
  (3, 2, 'Fungai Murerekwa', 'reply', 'Thank you Farai — our Agromall onboarding dossier and API specification have been sent to your team.', '2026-12-01 04:04:06');

-- Data for table `page_sections` (7 rows)
INSERT INTO `page_sections` (`section_key`, `page_slug`, `title`, `content`, `meta_json`, `updated_at`) VALUES
  ('about_experience', 'about', 'Our Experience', 'Over the past two decades, we have developed numerous software applications and systems for various enterprises and statutory bodies as well as fellow solution providers who required tailored systems for their own customers.\n\nOur software solutions are robust, secure, scalable, and customisable to enable all types and sizes of institutions across both the public and private sectors in Zimbabwe and across African borders. We take pride in delivering customer-centric solutions because our clients always come first in our line of work.', '{\"sectors\":[\"Banking & Microfinance\",\"E-Government & Statutory Bodies\",\"Telecoms & MNOs\",\"Pensions & Health Insurance\",\"Agriculture\"]}', '2026-12-01 04:04:06'),
  ('about_mission', 'about', 'Mission', 'We transform Africa through enterprise business solutions.', NULL, '2026-12-01 04:04:06'),
  ('about_story', 'about', 'Our Story', 'Afrosoft Holdings was established in April 1999 by a consortium of business people from the banking and allied industries as a research project specializing in software development, engineering, and distribution of software-related solutions.\n\nIn 2014 we re-branded ourselves to match our newfound purpose. This re-branding exercise involved redefining our core product lines and introducing a new corporate identity. With all these tools in our artillery, we stay on the pursuit of being a brand that impacts lives such as yours.\n\nAfrosoft Holdings has grown to serve the rest of Africa by opening offices in Zambia trading under the same name and in Tanzania trading under the name Breakthrough Technologies Africa.\n\nWe can\'t wait for you to be a part of our story!', '{\"founded\":1999,\"rebranded\":2014,\"offices\":[\"Zimbabwe (HQ)\",\"Zambia\",\"Tanzania (Breakthrough Technologies Africa)\"]}', '2026-12-01 04:04:06'),
  ('about_vision', 'about', 'Vision', 'The leading enterprise business solutions provider for Africa.', NULL, '2026-12-01 04:04:06'),
  ('quality_policy_compliance', 'quality-policy', 'Compliance & QMS Commitment', 'To achieve the above we comply with all statutory and regulatory requirements in order to offer outstanding services to our customers and other stakeholders.\n\nTo achieve the above we have put in place a Quality Management System based on the ISO 9001 standards as a basis for continuously monitoring and improving our performance.\n\nI therefore call for total commitment to Quality in all we touch as Team AFROSOFT. Our chosen \"differential focus strategy\" implies high value and quality service delivery to our clients. Total Quality Management System implementation is therefore not an option but our survival.', NULL, '2026-12-01 04:04:06'),
  ('quality_policy_intro', 'quality-policy', 'Afrosoft Holdings Quality Policy', 'Afrosoft Holdings is an empowerment vehicle developing and providing integrated, high-quality, world-class information technology solutions distributed globally through approved and certified agents. The company is dedicated to the quality policy that will ensure that its products and services fully meet the requirements of the customers at all times.\n\nThe scope of our solution packages covers the Commercial and Public sectors.', '{\"standard\":\"ISO 9001\",\"signed_by\":\"Afrosoft GCEO\",\"signed_date\":\"21.06.2024\"}', '2026-12-01 04:04:06'),
  ('quality_policy_objectives', 'quality-policy', 'Quality Objectives', '[\"To provide high quality, integrated, mission critical, information technology solutions that meet the client\'s specific requirements.\",\"To provide cost effective, quality products and timely service.\",\"To maintain 100% retention of performing customers and suppliers.\",\"To establish excellent communication with both internal and external customers.\",\"To realize high return on investment through secure and assured growth.\",\"To maintain competent staff through periodic training and development programs.\",\"To recruit and retain only the best members of staff, offering market related remuneration to good performers.\"]', NULL, '2026-12-01 04:04:06');

-- Data for table `activity_logs` (5 rows)
INSERT INTO `activity_logs` (`id`, `actor`, `action_title`, `description`, `category`, `created_at`) VALUES
  (1, 'Afrosoft Administrator', 'CMS Initialized', 'Database schema seeded with Afrosoft Holdings content, 12 systems, and 20 team profiles.', 'system', '2026-12-01 04:04:06'),
  (2, 'Tendai Mushonga', 'Inquiry Assigned', 'Ticket #AF-2401 (Core Banking Integration) assigned to Engineering Architecture.', 'inquiry', '2026-12-01 04:04:06'),
  (3, 'Afrosoft Administrator', 'Hero Carousel Published', '4 interactive 100vh hero slides published for Afrosoft Software for Africa.', 'content', '2026-12-01 04:04:06'),
  (4, 'Shahnaaz Ismail', 'Careers Portal Updated', '5 open engineering and business development roles active on /careers/.', 'career', '2026-12-01 04:04:06'),
  (5, 'Afrosoft Administrator', 'Quality Policy Verified', 'ISO 9001 Quality Management System statement synced (21.06.2024).', 'content', '2026-12-01 04:04:06');

SET FOREIGN_KEY_CHECKS = 1;
