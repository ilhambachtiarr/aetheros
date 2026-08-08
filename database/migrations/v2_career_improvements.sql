-- ============================================================
-- AthenaOS V2 Career Module Improvements Migration
-- Date: 2026-07-24
-- Scope: Bug Bounty Analytics (severity), GitHub API-ready cols,
--         Certifications table
-- ============================================================

-- 1. Add severity column to career_logs (for Bug Bounty severity analytics)
ALTER TABLE career_logs
    ADD COLUMN severity ENUM('info','low','medium','high','critical') DEFAULT 'low' AFTER status_vulnerability;

-- 2. Add GitHub API-ready columns to career_logs
ALTER TABLE career_logs
    ADD COLUMN github_repo VARCHAR(200) DEFAULT NULL AFTER description,
    ADD COLUMN github_url VARCHAR(500) DEFAULT NULL AFTER github_repo,
    ADD COLUMN commit_sha VARCHAR(40) DEFAULT NULL AFTER github_url;

-- 3. Create certifications table for Certification & Learning Progress
CREATE TABLE IF NOT EXISTS certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    provider VARCHAR(150) DEFAULT NULL,
    category ENUM('certification','course','training','bootcamp') NOT NULL DEFAULT 'certification',
    status ENUM('planned','in_progress','completed','expired') NOT NULL DEFAULT 'planned',
    progress_percent TINYINT UNSIGNED DEFAULT 0,
    start_date DATE DEFAULT NULL,
    completion_date DATE DEFAULT NULL,
    expiry_date DATE DEFAULT NULL,
    credential_url VARCHAR(500) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    duration_hours DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Log this migration in system_logs
INSERT INTO system_logs (action_message, log_time)
VALUES ('migration: V2 Career improvements - added severity + GitHub columns to career_logs, created certifications table', NOW());
