-- ============================================================
-- AthenaOS V2 Energy Module Improvements Migration
-- Date: 2026-07-24
-- Scope: Body Fat %, Workout Calendar, Mood/Sleep/Recovery (daily_recovery_logs)
-- ============================================================

-- 1. Add target_body_fat_percent to body_profile
ALTER TABLE body_profile
    ADD COLUMN target_body_fat_percent DECIMAL(4,1) DEFAULT NULL AFTER target_weight_kg;

-- 2. Add body_fat_percent to weight_logs
ALTER TABLE weight_logs
    ADD COLUMN body_fat_percent DECIMAL(4,1) DEFAULT NULL AFTER weight_kg;

-- 3. Create daily_recovery_logs table for Mood, Sleep, and Recovery tracking
CREATE TABLE IF NOT EXISTS daily_recovery_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    log_date DATE NOT NULL UNIQUE,
    sleep_hours DECIMAL(3,1) DEFAULT 7.0,
    sleep_quality ENUM('poor','fair','good','excellent') DEFAULT 'good',
    mood ENUM('terrible','bad','neutral','good','great') DEFAULT 'good',
    recovery_score TINYINT UNSIGNED DEFAULT 80,
    notes VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Log this migration in system_logs
INSERT INTO system_logs (action_message, log_time)
VALUES ('migration: V2 Energy improvements - added body fat columns, created daily_recovery_logs table', NOW());
