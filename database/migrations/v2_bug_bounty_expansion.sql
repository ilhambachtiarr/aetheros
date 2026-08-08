-- ============================================================
-- AthenaOS V2: Bug Bounty Framework Expansion Migration
-- ============================================================

-- 1. Vulnerability Categories (Taxonomy Reference Table)
CREATE TABLE IF NOT EXISTS `vulnerability_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_name` VARCHAR(100) NOT NULL,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `description` TEXT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bug Bounty Programs
CREATE TABLE IF NOT EXISTS `bug_bounty_programs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `program_type` ENUM('public', 'private', 'vdp') DEFAULT 'public',
  `scope_notes` TEXT NULL,
  `competition_level` ENUM('low', 'medium', 'high') DEFAULT 'medium',
  `status` ENUM('active', 'paused', 'completed') DEFAULT 'active',
  `started_at` DATE NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bug Bounty Checklist Templates (Roadmap §7 Master SOP)
CREATE TABLE IF NOT EXISTS `bug_bounty_checklist_templates` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category` ENUM('pre-testing', 'id-endpoint', 'money-quota', 'xss-input', 'upload', 'pre-submit') NOT NULL,
  `item_text` TEXT NOT NULL,
  `display_order` INT DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bug Bounty Checklist Progress
CREATE TABLE IF NOT EXISTS `bug_bounty_checklist_progress` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `bug_bounty_program_id` INT NOT NULL,
  `checklist_template_id` INT NOT NULL,
  `is_checked` TINYINT(1) DEFAULT 0,
  `checked_at` DATETIME NULL,
  UNIQUE KEY `uniq_prog_template` (`bug_bounty_program_id`, `checklist_template_id`),
  INDEX `idx_program_id` (`bug_bounty_program_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bug Bounty Learning Milestones (Roadmap §15 & §20)
CREATE TABLE IF NOT EXISTS `bug_bounty_learning_milestones` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `period_type` ENUM('week', 'month') NOT NULL,
  `period_number` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `focus_text` TEXT NOT NULL,
  `completed` TINYINT(1) DEFAULT 0,
  `completed_at` DATETIME NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_period` (`period_type`, `period_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Add columns to career_logs
ALTER TABLE `career_logs` ADD COLUMN `vulnerability_category_id` INT NULL AFTER `log_type`;
ALTER TABLE `career_logs` ADD COLUMN `bug_bounty_program_id` INT NULL AFTER `vulnerability_category_id`;
ALTER TABLE `career_logs` ADD COLUMN `cwe_id` VARCHAR(50) NULL AFTER `bug_bounty_program_id`;
ALTER TABLE `career_logs` ADD COLUMN `cvss_score` DECIMAL(3,1) NULL AFTER `cwe_id`;
ALTER TABLE `career_logs` ADD COLUMN `cvss_vector` VARCHAR(150) NULL AFTER `cvss_score`;
ALTER TABLE `career_logs` ADD COLUMN `outcome` ENUM('pending','accepted','duplicate','informative','rejected','n_a') DEFAULT 'pending' AFTER `severity`;
ALTER TABLE `career_logs` ADD COLUMN `rejection_reason` ENUM('Duplicate','N-A','Informative','Out of Scope','Known Issue','Risk Accepted','Expected Behavior','False Positive','Insufficient Impact','Low Quality','Kurang PoC','Kurang Reproducible') NULL AFTER `outcome`;
ALTER TABLE `career_logs` ADD COLUMN `reward_amount` DECIMAL(12,2) NULL AFTER `rejection_reason`;

-- 7. Seed Vulnerability Categories
INSERT IGNORE INTO `vulnerability_categories` (`id`, `code`, `category_name`, `description`) VALUES
(1, 'idor', 'IDOR', 'Insecure Direct Object Reference (Swap ID antar akun)'),
(2, 'broken_access_control', 'Broken Access Control', 'Otorisasi & Kontrol Akses Lemah'),
(3, 'xss', 'XSS (Cross-Site Scripting)', 'Reflected, Stored, dan DOM-based XSS'),
(4, 'csrf', 'CSRF', 'Cross-Site Request Forgery'),
(5, 'business_logic', 'Business Logic Flaw', 'Bypass alur bisnis & asumsi developer'),
(6, 'ssrf', 'SSRF', 'Server-Side Request Forgery'),
(7, 'jwt_oauth', 'JWT & OAuth Flaws', 'Kerentanan token JWT & OAuth flow'),
(8, 'graphql', 'GraphQL Misconfig', 'Introspection & field authorization bypass'),
(9, 'race_condition', 'Race Condition', 'Kondisi balapan pada batas kuota/saldo'),
(10, 'ssti_sqli', 'SSTI / Command / SQLi', 'Template injection, command execution, SQL injection'),
(11, 'cache_smuggling', 'Cache Poisoning / Smuggling', 'HTTP Cache Poisoning & Request Smuggling');

-- 8. Seed Master SOP Checklist Templates (Roadmap §7)
INSERT IGNORE INTO `bug_bounty_checklist_templates` (`id`, `category`, `item_text`, `display_order`) VALUES
(1, 'pre-testing', 'Saya tahu endpoint ini in-scope', 1),
(2, 'pre-testing', 'Saya sudah punya minimal 2 akun dengan role berbeda (jika relevan)', 2),
(3, 'pre-testing', 'Saya sudah baca response normal (baseline) sebelum memodifikasi apapun', 3),
(4, 'pre-testing', 'Saya sudah cek apakah ada rate limiting yang perlu diperhatikan sebelum fuzzing', 4),
(5, 'id-endpoint', 'Sudah diuji swap ID antar akun (IDOR)', 5),
(6, 'id-endpoint', 'Sudah diuji di semua HTTP method yang didukung', 6),
(7, 'id-endpoint', 'Sudah diuji dengan role lebih rendah mengakses resource role lebih tinggi', 7),
(8, 'money-quota', 'Sudah diuji manipulasi harga/quantity di request body', 8),
(9, 'money-quota', 'Sudah diuji pemakaian ulang kode/kupon', 9),
(10, 'money-quota', 'Sudah diuji kondisi race (paralel request)', 10),
(11, 'xss-input', 'Sudah diuji reflected/stored XSS dengan payload penanda unik', 11),
(12, 'xss-input', 'Sudah dicek apakah output di-escape sesuai konteks (HTML/JS/attribute)', 12),
(13, 'upload', 'Sudah diuji ekstensi ganda, MIME spoofing', 13),
(14, 'upload', 'Sudah dicek lokasi & permission file setelah upload', 14),
(15, 'pre-submit', 'Bug sudah direproduksi 2x dari awal', 15),
(16, 'pre-submit', 'PoC punya bukti visual (screenshot/video)', 16),
(17, 'pre-submit', 'Impact dijelaskan dalam bahasa bisnis, bukan hanya teknis', 17),
(18, 'pre-submit', 'Sudah dicek bukan termasuk exclusion program', 18);

-- 9. Seed Learning Milestones (Roadmap §15: 12 Weeks & Roadmap §20: 6 Months)
INSERT IGNORE INTO `bug_bounty_learning_milestones` (`period_type`, `period_number`, `title`, `focus_text`) VALUES
('week', 1, 'Minggu 1', 'Setup tools recon, subdomain enum dasar & HTTP/Linux fundamental'),
('week', 2, 'Minggu 2', 'Pipeline subfinder+httpx+katana & PortSwigger IDOR labs'),
('week', 3, 'Minggu 3', 'Historical URL (gau/wayback) & Praktik IDOR di target VDP'),
('week', 4, 'Minggu 4', 'Parameter discovery (Arjun) & Submit report pertama (VDP)'),
('week', 5, 'Minggu 5', 'Pilih program bounty pertama & mapping role/fitur bisnis'),
('week', 6, 'Minggu 6', 'Recon & mapping penuh target pilihan, draft report kandidat'),
('week', 7, 'Minggu 7', 'Recon target kedua (paralel) & deep dive IDOR/Kupon/JWT'),
('week', 8, 'Minggu 8', 'Automasi pipeline recon pribadi & lab XSS/CSRF/SSRF'),
('week', 9, 'Minggu 9', 'Chaining 2 bug (business logic + API) & Submit report #2'),
('week', 10, 'Minggu 10', 'Race condition (Turbo Intruder), SSTI & Submit report #3'),
('week', 11, 'Minggu 11', 'Review keseluruhan metodologi & compile portofolio report'),
('week', 12, 'Minggu 12', 'Rencana scaling, spesialisasi 1 kategori & evaluasi KPI'),
('month', 1, 'Bulan 1', 'Fundamental HTTP, Linux, networking + PortSwigger Academy dasar'),
('month', 2, 'Bulan 2', 'Recon tooling + Burp Suite mendalam + mulai VDP program'),
('month', 3, 'Bulan 3', 'Fokus IDOR, Access Control, Business Logic dasar di program bounty pertama'),
('month', 4, 'Bulan 4', 'Perluas ke API security (REST/GraphQL), JWT, OAuth'),
('month', 5, 'Bulan 5', 'Perdalam kategori lanjutan (SSRF, Race Condition, SSTI) + chaining bug'),
('month', 6, 'Bulan 6', 'Scaling: automasi recon pribadi, multi-target, mulai spesialisasi 1 kategori');
