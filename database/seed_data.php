<?php
/**
 * Smart School - Database Seeder Web Interface
 * Imports sample data from Sep 1, 2026 to Dec 2, 2026 with authentic Indian names.
 */

require_once __DIR__ . '/../config/database.php';

$sql_file = __DIR__ . '/school_data_sep_to_dec.sql';
$success = false;
$error = '';
$statements_run = 0;

if (file_exists($sql_file)) {
    $sql_content = file_get_contents($sql_file);

    // Disable foreign keys temporarily
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");

    if (mysqli_multi_query($conn, $sql_content)) {
        do {
            $statements_run++;
            if ($result = mysqli_store_result($conn)) {
                mysqli_free_result($result);
            }
        } while (mysqli_more_results($conn) && mysqli_next_result($conn));

        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        $success = true;
    } else {
        $error = mysqli_error($conn);
    }
} else {
    $error = "SQL file not found at: " . htmlspecialchars($sql_file);
}

// Fetch record counts
$counts = [];
$tables = ['admin', 'teacher', 'parent', 'classes', 'subjects', 'students', 'attendance', 'attendance_correction', 'announcements', 'notices'];
foreach ($tables as $t) {
    $res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM `$t`");
    if ($res) {
        $r = mysqli_fetch_assoc($res);
        $counts[$t] = $r['total'];
    } else {
        $counts[$t] = 'Error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Seeder | Smart School</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 40px 15px; }
        .card { border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
        .badge-table { font-size: 13px; font-weight: 600; padding: 6px 12px; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container" style="max-width: 780px;">
    <div class="card p-4 p-md-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">Smart School Database Seeder</h2>
            <p class="text-muted">Data range: <strong>September 1, 2026 &mdash; December 2, 2026</strong> (Authentic Indian Names)</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <div>
                    <strong>Data Imported Successfully!</strong> All tables have been populated with meaningful school records.
                </div>
            </div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger" role="alert">
                <strong>Import Error:</strong> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <h5 class="fw-semibold mt-3 mb-3">Current Database Records</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Table Name</th>
                        <th>Description</th>
                        <th class="text-end">Record Count</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><code>admin</code></td><td>Administrators (Rajesh Sharma, Priya Patel)</td><td class="text-end"><span class="badge bg-primary badge-table"><?= $counts['admin'] ?? 0 ?></span></td></tr>
                    <tr><td><code>teacher</code></td><td>Teaching Staff (Mathematics, Science, English, etc.)</td><td class="text-end"><span class="badge bg-primary badge-table"><?= $counts['teacher'] ?? 0 ?></span></td></tr>
                    <tr><td><code>parent</code></td><td>Registered Parents</td><td class="text-end"><span class="badge bg-primary badge-table"><?= $counts['parent'] ?? 0 ?></span></td></tr>
                    <tr><td><code>classes</code></td><td>Class 8-A, 9-A, 10-A, 10-B</td><td class="text-end"><span class="badge bg-info badge-table"><?= $counts['classes'] ?? 0 ?></span></td></tr>
                    <tr><td><code>subjects</code></td><td>Assigned Subjects & Teachers</td><td class="text-end"><span class="badge bg-info badge-table"><?= $counts['subjects'] ?? 0 ?></span></td></tr>
                    <tr><td><code>students</code></td><td>Enrolled Students with Parent & Class linkages</td><td class="text-end"><span class="badge bg-success badge-table"><?= $counts['students'] ?? 0 ?></span></td></tr>
                    <tr><td><code>attendance</code></td><td>Daily Attendance records (1 Sep to 2 Dec 2026)</td><td class="text-end"><span class="badge bg-success badge-table"><?= $counts['attendance'] ?? 0 ?></span></td></tr>
                    <tr><td><code>attendance_correction</code></td><td>Correction Requests (Approved/Rejected/Pending)</td><td class="text-end"><span class="badge bg-warning text-dark badge-table"><?= $counts['attendance_correction'] ?? 0 ?></span></td></tr>
                    <tr><td><code>announcements</code></td><td>Unified Announcements (Admin &amp; Teachers)</td><td class="text-end"><span class="badge bg-secondary badge-table"><?= $counts['announcements'] ?? 0 ?></span></td></tr>
                    <tr><td><code>notices</code></td><td>School Notices (Events, Exams, Holidays)</td><td class="text-end"><span class="badge bg-secondary badge-table"><?= $counts['notices'] ?? 0 ?></span></td></tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4 d-flex justify-content-between">
            <a href="../auth/login.php" class="btn btn-primary px-4 py-2">Go to Login Page &rarr;</a>
            <a href="seed_data.php" class="btn btn-outline-secondary px-4 py-2">Re-run Seeder</a>
        </div>
    </div>
</div>
</body>
</html>
