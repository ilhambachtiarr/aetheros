<?php
$mysqli = new mysqli("127.0.0.1", "root", "", "athenaos_db");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error . "\n");
}

echo "Database connection successful!\n\n";

$tables = [
    "semesters",
    "courses",
    "cpl_tracking",
    "user_settings",
    "system_logs",
    "workout_programs",
    "tasks",
    "energy_logs",
    "career_logs",
    "reputation_logs",
    "body_profile",
    "weight_logs",
    "progress_photos"
];

printf("%-20s %-10s\n", "Table Name", "Row Count");
echo str_repeat("-", 32) . "\n";

foreach ($tables as $table) {
    $res = $mysqli->query("SELECT COUNT(*) as total FROM `$table`");
    $row = $res->fetch_assoc();
    printf("%-20s %-10d\n", $table, $row['total']);
}
