USE athenaos_db;

CREATE TABLE IF NOT EXISTS alignment_snapshots (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    snapshot_date     DATE          NOT NULL UNIQUE,
    alignment_index   DECIMAL(4,1)  NOT NULL,
    academic_score    DECIMAL(4,1)  NOT NULL,
    career_score      DECIMAL(4,1)  NOT NULL,
    reputation_score  DECIMAL(4,1)  NOT NULL,
    energy_score      DECIMAL(4,1)  NOT NULL,
    created_at        TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at        TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_snapshot_date (snapshot_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
