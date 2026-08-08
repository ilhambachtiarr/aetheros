USE athenaos_db;

-- Add uts_date and uas_date to semesters table if they don't exist
SET @dbname = DATABASE();
SET @tablename = "semesters";
SET @columnname1 = "uts_date";
SET @columnname2 = "uas_date";

SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      TABLE_SCHEMA = @dbname
      AND TABLE_NAME = @tablename
      AND COLUMN_NAME = @columnname1
  ) > 0,
  "SELECT 1",
  "ALTER TABLE semesters ADD COLUMN uts_date DATE NULL AFTER end_date, ADD COLUMN uas_date DATE NULL AFTER uts_date;"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Seed exam dates for Semester 3 (Active Semester) if NULL
UPDATE semesters 
SET uts_date = '2025-11-03', uas_date = '2026-01-05' 
WHERE semester_number = 3 AND (uts_date IS NULL OR uas_date IS NULL);
