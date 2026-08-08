-- ============================================================
-- AthenaOS V2 Reputation Module Improvements Migration
-- Date: 2026-07-24
-- Scope: Instagram Analytics (likes/reach), Community Service (role/beneficiaries),
--         Certificate Tracking (reputation_certificates)
-- ============================================================

-- 1. Add analytics and engagement/impact columns to reputation_logs
ALTER TABLE reputation_logs
    ADD COLUMN role VARCHAR(100) DEFAULT NULL AFTER description,
    ADD COLUMN beneficiaries_count INT UNSIGNED DEFAULT 0 AFTER role,
    ADD COLUMN likes_count INT UNSIGNED DEFAULT 0 AFTER beneficiaries_count,
    ADD COLUMN reach_count INT UNSIGNED DEFAULT 0 AFTER likes_count,
    ADD COLUMN post_url VARCHAR(500) DEFAULT NULL AFTER reach_count;

-- 2. Create reputation_certificates table for Certificate Tracking
CREATE TABLE IF NOT EXISTS reputation_certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    issuer VARCHAR(150) DEFAULT NULL,
    category ENUM('speaker','volunteer','organizer','award','community') NOT NULL DEFAULT 'volunteer',
    issue_date DATE DEFAULT NULL,
    credential_url VARCHAR(500) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Log this migration in system_logs
INSERT INTO system_logs (action_message, log_time)
VALUES ('migration: V2 Reputation improvements - added analytics columns to reputation_logs, created reputation_certificates table', NOW());
