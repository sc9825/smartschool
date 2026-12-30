<?php

$conn = mysqli_connect("localhost","root","","smart_school");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

/**
 * Ensure the unified announcements schema is applied and remove legacy teacher_announcements.
 */
$col_check = mysqli_query($conn, "SHOW COLUMNS FROM announcements LIKE 'created_by_role'");
if ($col_check && mysqli_num_rows($col_check) === 0) {
    mysqli_query($conn, "ALTER TABLE announcements ADD COLUMN created_by_role ENUM('admin','teacher') NOT NULL DEFAULT 'admin' AFTER created_by");
}

$legacy_tbl = mysqli_query($conn, "SHOW TABLES LIKE 'teacher_announcements'");
if ($legacy_tbl && mysqli_num_rows($legacy_tbl) > 0) {
    mysqli_query(
        $conn,
        "INSERT INTO announcements (title, description, created_by, created_by_role, created_at)
         SELECT title, description, teacher_id, 'teacher', created_at FROM teacher_announcements"
    );
    mysqli_query($conn, "DROP TABLE IF EXISTS teacher_announcements");
}

?>