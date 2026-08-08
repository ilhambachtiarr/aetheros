-- ============================================================
-- AthenaOS V2 Foundation Migration
-- File    : v2_foundation_migration.sql
-- Date    : 2026-07-23
-- Scope   : 7 tabel baru + seed data
-- Rules   : Safe-delete + audit trail (AGENTS.md #3, #4)
--           Zero breaking change ke tabel V1 yang sudah ada
-- ============================================================

USE athenaos_db;

-- ============================================================
-- 1. alignment_weights
-- Single-row overwrite pattern (sama dengan user_settings)
-- Bobot default PERSIS sama dengan PRD v1.1.0 section 6
-- ============================================================
CREATE TABLE IF NOT EXISTS alignment_weights (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    label             VARCHAR(80)   NOT NULL DEFAULT 'Default',
    weight_academic   DECIMAL(4,3)  NOT NULL DEFAULT 0.400,
    weight_career     DECIMAL(4,3)  NOT NULL DEFAULT 0.300,
    weight_reputation DECIMAL(4,3)  NOT NULL DEFAULT 0.200,
    weight_energy     DECIMAL(4,3)  NOT NULL DEFAULT 0.100,
    is_active         TINYINT(1)    NOT NULL DEFAULT 1,
    created_at        TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO alignment_weights (id, label, weight_academic, weight_career, weight_reputation, weight_energy, is_active)
VALUES (1, 'Default V2 (PRD v1.1.0)', 0.400, 0.300, 0.200, 0.100, 1)
ON DUPLICATE KEY UPDATE
    label             = VALUES(label),
    weight_academic   = VALUES(weight_academic),
    weight_career     = VALUES(weight_career),
    weight_reputation = VALUES(weight_reputation),
    weight_energy     = VALUES(weight_energy),
    is_active         = VALUES(is_active);

-- ============================================================
-- 2. user_goals
-- Target kuantitatif per pilar — soft-delete via is_active
-- ============================================================
CREATE TABLE IF NOT EXISTS user_goals (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    pillar           ENUM('academic','career','reputation','energy') NOT NULL,
    goal_title       VARCHAR(150)  NOT NULL,
    goal_description TEXT          NULL,
    target_value     DECIMAL(10,2) NULL,
    target_unit      VARCHAR(30)   NULL,
    deadline         DATE          NULL,
    is_achieved      TINYINT(1)    NOT NULL DEFAULT 0,
    achieved_at      DATETIME      NULL,
    is_active        TINYINT(1)    NOT NULL DEFAULT 1,
    created_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_pillar    (pillar),
    INDEX idx_is_active (is_active),
    INDEX idx_deadline  (deadline)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. achievements (master badge/rule)
-- ============================================================
CREATE TABLE IF NOT EXISTS achievements (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    code        VARCHAR(50)   NOT NULL UNIQUE,
    name        VARCHAR(100)  NOT NULL,
    description TEXT          NULL,
    pillar      ENUM('academic','career','reputation','energy','global') NOT NULL,
    level       ENUM('bronze','silver','gold','platinum','diamond') NOT NULL DEFAULT 'bronze',
    icon        VARCHAR(10)   NULL,
    rule_type   VARCHAR(50)   NOT NULL,
    rule_value  INT           NOT NULL DEFAULT 0,
    is_active   TINYINT(1)    NOT NULL DEFAULT 1,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pillar    (pillar),
    INDEX idx_level     (level),
    INDEX idx_rule_type (rule_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. user_achievements (badge yang sudah diraih)
-- ============================================================
CREATE TABLE IF NOT EXISTS user_achievements (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    achievement_id INT       NOT NULL,
    achieved_at    DATETIME  NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes          TEXT      NULL,
    FOREIGN KEY (achievement_id) REFERENCES achievements(id) ON DELETE CASCADE,
    INDEX idx_achievement_id (achievement_id),
    INDEX idx_achieved_at    (achieved_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. streaks
-- ============================================================
CREATE TABLE IF NOT EXISTS streaks (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    category           ENUM('academic','gym','bug_bounty','github','quality_time') NOT NULL UNIQUE,
    current_count      INT  NOT NULL DEFAULT 0,
    longest_count      INT  NOT NULL DEFAULT 0,
    last_activity_date DATE NULL,
    updated_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO streaks (category, current_count, longest_count, last_activity_date) VALUES
    ('academic',     0, 0, NULL),
    ('gym',          0, 0, NULL),
    ('bug_bounty',   0, 0, NULL),
    ('github',       0, 0, NULL),
    ('quality_time', 0, 0, NULL)
ON DUPLICATE KEY UPDATE category = VALUES(category);

-- ============================================================
-- 6. notifications
-- ============================================================
CREATE TABLE IF NOT EXISTS notifications (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    type         ENUM('deadline','target','streak','alignment','workout','quality_time','achievement') NOT NULL,
    title        VARCHAR(150)  NOT NULL,
    message      TEXT          NOT NULL,
    pillar       ENUM('academic','career','reputation','energy','global') NULL,
    source_table VARCHAR(60)   NULL,
    source_id    INT           NULL,
    is_read      TINYINT(1)    NOT NULL DEFAULT 0,
    read_at      DATETIME      NULL,
    expires_at   DATETIME      NULL,
    created_at   TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_is_read  (is_read),
    INDEX idx_type     (type),
    INDEX idx_pillar   (pillar),
    INDEX idx_created  (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 7. insights_cache (JSON native MySQL 8.0)
-- ============================================================
CREATE TABLE IF NOT EXISTS insights_cache (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    cache_key    VARCHAR(100)  NOT NULL UNIQUE,
    pillar       ENUM('academic','career','reputation','energy','global') NOT NULL,
    insight_type VARCHAR(60)   NOT NULL,
    payload      JSON          NOT NULL,
    generated_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    expires_at   DATETIME      NULL,
    INDEX idx_cache_key  (cache_key),
    INDEX idx_pillar     (pillar),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED: achievements (20 badge, 5 per pilar)
-- ON DUPLICATE KEY UPDATE untuk idempotency
-- ============================================================

-- PILAR AKADEMIK
INSERT INTO achievements (code, name, description, pillar, level, icon, rule_type, rule_value, is_active) VALUES
('ACADEMIC_FIRST_TASK',  'Task Pertama Diselesaikan',      'Selesaikan satu tugas akademik pertama kali di AthenaOS.',                      'academic', 'bronze',   '🎓', 'count',     1,  1),
('ACADEMIC_STREAK_7',    'Belajar 7 Hari Berturut',        'Catat aktivitas akademik selama 7 hari berturut-turut tanpa jeda.',              'academic', 'silver',   '📚', 'streak',    7,  1),
('ACADEMIC_STREAK_30',   'Belajar 30 Hari Berturut',       'Catat aktivitas akademik selama 30 hari berturut-turut — konsistensi juara.',    'academic', 'gold',     '🏆', 'streak',   30,  1),
('ACADEMIC_GPA_390',     'IPK Kumulatif >= 3.90',          'Raih IPK kumulatif tertimbang di atas 3.90 — sesuai target PRD.',               'academic', 'gold',     '⭐', 'score',   390,  1),
('ACADEMIC_CPL_TARGET',  'CPL KK1 Tercapai',               'Dorong skor CPL KK1 melampaui target 85.00 yang ditetapkan prodi.',             'academic', 'platinum', '🎯', 'milestone', 85,  1)
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), is_active = VALUES(is_active);

-- PILAR KARIER
INSERT INTO achievements (code, name, description, pillar, level, icon, rule_type, rule_value, is_active) VALUES
('CAREER_FIRST_LOG',         'Log Karier Pertama',              'Catat aktivitas karier pertama kali di AthenaOS.',                              'career', 'bronze',   '💼', 'count',    1,  1),
('CAREER_BUG_BOUNTY_FIRST',  'Bug Bounty Pertama',              'Submit temuan bug bounty pertama — langkah awal perjalanan keamanan siber.',    'career', 'silver',   '🐛', 'count',    1,  1),
('CAREER_GITHUB_STREAK_7',   'GitHub Commit 7 Hari Berturut',   'Commit ke GitHub selama 7 hari berturut-turut — konsistensi koding.',           'career', 'silver',   '🔥', 'streak',   7,  1),
('CAREER_BUG_BOUNTY_10',     '10 Bug Bounty Submission',        'Kumpulkan 10 submission bug bounty — perjalanan menuju expert.',                'career', 'gold',     '🛡', 'count',   10,  1),
('CAREER_GITHUB_100',        '100 GitHub Commit',               'Raih 100 commit GitHub total — produktivitas koding yang konsisten.',           'career', 'platinum', '🧑', 'count',  100,  1)
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), is_active = VALUES(is_active);

-- PILAR REPUTASI
INSERT INTO achievements (code, name, description, pillar, level, icon, rule_type, rule_value, is_active) VALUES
('REPUTATION_FIRST_LOG',       'Aktivitas Reputasi Pertama',           'Catat aktivitas reputasi pertama kali — membangun jejak sosial.',                           'reputation', 'bronze', '🌟', 'count',    1,  1),
('REPUTATION_COMMUNITY_5',     '5 Kegiatan Pengabdian Masyarakat',     'Selesaikan 5 kegiatan pengabdian masyarakat bersama Bu Fersellia.',                         'reputation', 'silver', '🤝', 'count',    5,  1),
('REPUTATION_IG_10',           '10 Konten Instagram',                  'Publikasikan 10 konten Instagram untuk program studi.',                                      'reputation', 'silver', '📸', 'count',   10,  1),
('REPUTATION_COMMUNITY_20',    '20 Kegiatan Pengabdian Masyarakat',    'Mencapai 20 kegiatan pengabdian masyarakat — dampak nyata untuk komunitas.',                 'reputation', 'gold',   '🏅', 'count',   20,  1),
('REPUTATION_HOURS_50',        '50 Jam Aktivitas Reputasi',            'Kumpulkan total 50 jam aktivitas reputasi — dedikasi penuh.',                               'reputation', 'gold',   '⏱', 'count',   50,  1)
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), is_active = VALUES(is_active);

-- PILAR ENERGI
INSERT INTO achievements (code, name, description, pillar, level, icon, rule_type, rule_value, is_active) VALUES
('ENERGY_FIRST_GYM',       'Sesi Gym Pertama',          'Catat sesi gym pertama — perjalanan menuju tubuh ideal dimulai.',                'energy', 'bronze',   '💪', 'count',     1,  1),
('ENERGY_GYM_STREAK_7',    'Gym 7 Hari Berturut',       'Latihan gym selama 7 hari berturut-turut — konsistensi adalah kunci.',          'energy', 'silver',   '🔥', 'streak',    7,  1),
('ENERGY_QUALITY_TIME_10', '10 Sesi Quality Time',      'Catat 10 sesi quality time bersama orang tersayang — keseimbangan hidup.',      'energy', 'silver',   '❤', 'count',    10,  1),
('ENERGY_GYM_STREAK_30',   'Gym 30 Hari Berturut',      'Latihan gym selama 30 hari berturut-turut — level disiplin tertinggi.',         'energy', 'gold',     '🏋', 'streak',   30,  1),
('ENERGY_WEIGHT_TARGET',   'Target Berat Badan Tercapai','Berat badan mencapai atau melampaui target yang ditetapkan di body profile.',  'energy', 'platinum', '⚖', 'milestone', 1,  1)
ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description), is_active = VALUES(is_active);
