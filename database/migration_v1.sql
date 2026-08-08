-- ============================================================
-- AthenaOS Database Migration v1.0
-- Dependency-safe CREATE TABLE order:
--   1. semesters
--   2. courses              (FK -> semesters)
--   3. cpl_tracking
--   4. workout_programs     (BEFORE energy_logs!)
--   5. energy_logs          (FK -> workout_programs)
--   6. tasks                (FK -> courses)
--   7. career_logs
--   8. reputation_logs
--   9. body_profile
--  10. weight_logs
--  11. progress_photos      (FK -> energy_logs)
--  12. user_settings
--  13. system_logs
-- ============================================================

CREATE DATABASE IF NOT EXISTS athenaos_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE athenaos_db;

-- ============================================================
-- 1. semesters
-- ============================================================
CREATE TABLE IF NOT EXISTS semesters (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    semester_number  TINYINT NOT NULL UNIQUE,
    academic_year    VARCHAR(9) NOT NULL,
    sks_target       INT NOT NULL DEFAULT 0,
    ipk_semester     DECIMAL(3,2) NULL,
    status           ENUM('completed','active','planned') NOT NULL DEFAULT 'planned',
    start_date       DATE NULL,
    end_date         DATE NULL,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO semesters
    (semester_number, academic_year, sks_target, ipk_semester, status, start_date, end_date)
VALUES
    (1, '2024/2025', 20, 3.85, 'completed', '2024-09-01', '2025-01-15'),
    (2, '2024/2025', 21, 3.88, 'completed', '2025-02-01', '2025-06-15'),
    (3, '2025/2026', 24, NULL, 'active',    '2025-09-01', '2026-01-15'),
    (4, '2025/2026', 20, NULL, 'planned',   '2026-02-01', '2026-06-15'),
    (5, '2026/2027', 20, NULL, 'planned',   NULL,         NULL),
    (6, '2026/2027', 20, NULL, 'planned',   NULL,         NULL),
    (7, '2027/2028', 18, NULL, 'planned',   NULL,         NULL),
    (8, '2027/2028', 15, NULL, 'planned',   NULL,         NULL);

-- ============================================================
-- 2. courses (FK -> semesters)
-- ============================================================
CREATE TABLE IF NOT EXISTS courses (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    semester_id  INT NOT NULL,
    course_code  VARCHAR(20) NOT NULL UNIQUE,
    course_name  VARCHAR(100) NOT NULL,
    sks          INT NOT NULL,
    lecturer     VARCHAR(100) NOT NULL,
    target_grade VARCHAR(2) DEFAULT 'A',
    final_grade  VARCHAR(2) NULL,
    cpl_target   VARCHAR(50) DEFAULT 'KK1',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed: KRS Semester 3 (semester_id=3)
INSERT INTO courses
    (semester_id, course_code, course_name, sks, lecturer, target_grade, cpl_target)
VALUES
    (3, 'MKKKTI37', 'Arsitektur dan Organisasi Komputer',       2, 'FAHMI FACHRI, S.M., M.Kom., M.Kom.',       'A', 'KU1'),
    (3, 'MKKUTI07', 'Basis Data',                               3, 'GHUFRON ZAIDA MUFLIH, M.Kom',              'A', 'KK3'),
    (3, 'MKKKTI14', 'Elektronika',                              3, 'AHMAD AFTAH SYUKRON, S.Si., M.Si.',        'A', 'P1'),
    (3, 'MKKKTI38', 'Interaksi Manusia dan Komputer',           2, 'ANISA LUTFIYANI, S.Kom, M.Pd.',            'A', 'KK1'),
    (3, 'MKKKTI28', 'Jaringan Komputer dan Komunikasi Data',    3, 'FERSELLIA, S.Kom, M.Kom',                  'A', 'KK4'),
    (3, 'MKKUTI10', 'Metode Numerik',                           3, 'ATHIYA MAHMUD HANNA, S.Si., M.Si.',        'A', 'P1'),
    (3, 'MKKUTI06', 'Matematika Diskrit',                       3, 'ENDANG WAHYUNINGSIH, M.Pd.',               'A', 'P1'),
    (3, 'MKKKTI27', 'Pemrograman Berorientasi Objek',           3, 'DANNY DECZI NASDAL',                       'A', 'KK1'),
    (3, 'MKKTI09',  'Sistem Operasi',                           2, 'AHMAD SAEKHU, M.Pd, M.Kom',                'A', 'KU1');

-- ============================================================
-- 3. cpl_tracking
-- ============================================================
CREATE TABLE IF NOT EXISTS cpl_tracking (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    cpl_code      VARCHAR(20) NOT NULL UNIQUE,
    description   VARCHAR(150) NULL,
    target_score  DECIMAL(5,2) NOT NULL,
    current_score DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    last_updated  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO cpl_tracking (cpl_code, description, target_score, current_score)
VALUES ('KK1', 'Pemrograman Web/Mobile', 85.00, 84.29);

-- ============================================================
-- 4. workout_programs  <-- HARUS sebelum energy_logs!
-- ============================================================
CREATE TABLE IF NOT EXISTS workout_programs (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    day_of_week        ENUM('senin','selasa','rabu','kamis','jumat','sabtu','minggu') NOT NULL,
    focus_area         VARCHAR(100) NOT NULL,
    target_description TEXT NULL,
    is_active          BOOLEAN NOT NULL DEFAULT TRUE,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. energy_logs (FK -> workout_programs ON DELETE SET NULL)
-- ============================================================
CREATE TABLE IF NOT EXISTS energy_logs (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    title              VARCHAR(150) NOT NULL,
    log_type           ENUM('gym','quality_time') NOT NULL,
    workout_program_id INT NULL,
    duration_hours     DECIMAL(4,2) DEFAULT 1.00,
    intensity          ENUM('low','medium','high') DEFAULT 'medium',
    log_date           DATE NOT NULL,
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (workout_program_id) REFERENCES workout_programs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. tasks (FK -> courses ON DELETE SET NULL)
-- ============================================================
CREATE TABLE IF NOT EXISTS tasks (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    title            VARCHAR(150) NOT NULL,
    pillar_category  ENUM('academic','career','reputation','energy') NOT NULL,
    course_id        INT NULL,
    duration_hours   DECIMAL(4,2) DEFAULT 1.00,
    status           ENUM('todo','doing','done') DEFAULT 'todo',
    due_date         DATE NOT NULL,
    completed_at     DATETIME NULL,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 7. career_logs
-- ============================================================
CREATE TABLE IF NOT EXISTS career_logs (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    title                VARCHAR(150) NOT NULL,
    log_type             ENUM('bug_bounty','insight_id','github_commit') NOT NULL,
    description          TEXT,
    status_vulnerability ENUM('none','submitted','triaged','resolved','duplicated') DEFAULT 'none',
    duration_hours       DECIMAL(4,2) DEFAULT 1.00,
    log_date             DATE NOT NULL,
    created_at           TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 8. reputation_logs
-- ============================================================
CREATE TABLE IF NOT EXISTS reputation_logs (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    title          VARCHAR(150) NOT NULL,
    log_type       ENUM('community_service','instagram_content') NOT NULL,
    description    TEXT,
    duration_hours DECIMAL(4,2) DEFAULT 1.00,
    log_date       DATE NOT NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 9. body_profile
-- ============================================================
CREATE TABLE IF NOT EXISTS body_profile (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    height_cm         DECIMAL(5,2) NOT NULL,
    initial_weight_kg DECIMAL(5,2) NOT NULL,
    target_weight_kg  DECIMAL(5,2) NULL,
    updated_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 10. weight_logs
-- ============================================================
CREATE TABLE IF NOT EXISTS weight_logs (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    weight_kg  DECIMAL(5,2) NOT NULL,
    log_date   DATE NOT NULL,
    note       VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 11. progress_photos (FK -> energy_logs ON DELETE SET NULL)
-- ============================================================
CREATE TABLE IF NOT EXISTS progress_photos (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    energy_log_id  INT NULL,
    weight_at_time DECIMAL(5,2) NULL,
    photo_path     VARCHAR(255) NOT NULL,
    taken_at       DATE NOT NULL,
    notes          TEXT NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (energy_log_id) REFERENCES energy_logs(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 12. user_settings
-- ============================================================
CREATE TABLE IF NOT EXISTS user_settings (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    theme_preference ENUM('light','night') NOT NULL DEFAULT 'night',
    updated_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO user_settings (theme_preference) VALUES ('night');

-- ============================================================
-- 13. system_logs (Audit Trail)
-- ============================================================
CREATE TABLE IF NOT EXISTS system_logs (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    action_message TEXT NOT NULL,
    log_time       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Recommended indexes for performance (FK columns + date lookups)
-- ============================================================
ALTER TABLE courses         ADD INDEX idx_courses_semester_id   (semester_id);
ALTER TABLE tasks           ADD INDEX idx_tasks_course_id       (course_id);
ALTER TABLE tasks           ADD INDEX idx_tasks_due_date        (due_date);
ALTER TABLE energy_logs     ADD INDEX idx_energy_log_date       (log_date);
ALTER TABLE career_logs     ADD INDEX idx_career_log_date       (log_date);
ALTER TABLE reputation_logs ADD INDEX idx_reputation_log_date   (log_date);
ALTER TABLE weight_logs     ADD INDEX idx_weight_log_date       (log_date);
ALTER TABLE progress_photos ADD INDEX idx_progress_taken_at     (taken_at);
ALTER TABLE progress_photos ADD INDEX idx_progress_energy_log   (energy_log_id);
