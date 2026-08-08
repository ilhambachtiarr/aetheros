USE athenaos_db;

SELECT 'semesters'    AS table_name, COUNT(*) AS total_rows FROM semesters
UNION ALL
SELECT 'courses'      AS table_name, COUNT(*) AS total_rows FROM courses
UNION ALL
SELECT 'cpl_tracking' AS table_name, COUNT(*) AS total_rows FROM cpl_tracking
UNION ALL
SELECT 'user_settings' AS table_name, COUNT(*) AS total_rows FROM user_settings
UNION ALL
SELECT 'system_logs'  AS table_name, COUNT(*) AS total_rows FROM system_logs;
