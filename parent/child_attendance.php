<?php

session_start(); if (isset($_SESSION['parent_user_id'])) { $_SESSION['user_id'] = $_SESSION['parent_user_id']; $_SESSION['login_id'] = $_SESSION['parent_login_id']; $_SESSION['user_type'] = 'parent'; $_SESSION['fullname'] = $_SESSION['parent_fullname']; } 

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_type"] != "parent"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

$parent_id = $_SESSION["user_id"];

$sql = "SELECT
            students.fullname,
            students.student_id,
            COUNT(attendance.id) AS total_days,
            SUM(
                CASE
                    WHEN attendance.status='Present'
                    THEN 1 ELSE 0
                END
            ) AS present_days
        FROM students
        LEFT JOIN attendance
        ON students.id = attendance.student_id
        WHERE students.parent_id=?
        GROUP BY students.id";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $parent_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Child Attendance - Smart School</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">S</div>
            <div class="logo-text">
                <h3>Smart School</h3>
                <span>Parent Portal</span>
            </div>
        </div>

        <div class="sidebar-section">Main Menu</div>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php">
                    <span class="menu-icon">⌂</span>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="profile.php">
                    <span class="menu-icon">👤</span>
                    My Profile
                </a>
            </li>
            <li>
                <a href="child_attendance.php" class="active">
                    <span class="menu-icon">📊</span>
                    Child Attendance
                </a>
            </li>
            <li>
                <a href="attendance_history.php">
                    <span class="menu-icon">📅</span>
                    Attendance History
                </a>
            </li>
            <li>
                <a href="attendance_correction.php">
                    <span class="menu-icon">↻</span>
                    Correction Requests
                </a>
            </li>
        </ul>

        <div class="sidebar-section">Updates</div>
        <ul class="sidebar-menu">
            <li>
                <a href="notifications.php">
                    <span class="menu-icon">🔔</span>
                    Notifications
                </a>
            </li>
            <li>
                <a href="announcements.php">
                    <span class="menu-icon">📢</span>
                    Announcements
                </a>
            </li>
        </ul>

        <div class="sidebar-bottom">
            <ul class="sidebar-menu">
                <li>
                    <a href="../auth/logout.php" class="logout-link">
                        <span class="menu-icon">↪</span>
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-menu" onclick="toggleSidebar()">☰</button>
                <div class="page-title">
                    <h2>Child Attendance</h2>
                    <p>Overview of your child's school attendance</p>
                </div>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION["fullname"] ?? "P", 0, 1)); ?>
                </div>
                <div class="user-info">
                    <strong><?php echo htmlspecialchars($_SESSION["fullname"] ?? "Parent"); ?></strong>
                    <span>Parent</span>
                </div>
            </div>
        </header>

        <section class="dashboard-content">
            <div class="crud-toolbar">
                <div>
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Child Attendance Summary</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">View aggregate attendance records and percentages for your children.</p>
                </div>
                <div>
                    <a href="attendance_history.php" class="crud-btn crud-btn-primary">View Detailed History</a>
                </div>
            </div>

            <div class="crud-card">
                <div class="crud-card-header">
                    <h3>Attendance Overview</h3>
                </div>
                <div class="crud-card-body crud-table-wrap">
                    <table class="crud-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Total Days</th>
                                <th>Present Days</th>
                                <th>Percentage</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php
                                $total = intval($row["total_days"]);
                                $present = intval($row["present_days"]);
                                $percentage = $total > 0
                                    ? round(($present / $total) * 100, 2)
                                    : 0;
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row["student_id"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row["fullname"]); ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td><?php echo $present; ?></td>
                                    <td><strong><?php echo $percentage; ?>%</strong></td>
                                    <td>
                                        <?php if ($percentage < 75): ?>
                                            <span class="badge badge-danger">Low Attendance</span>
                                        <?php else: ?>
                                            <span class="badge badge-success">Good</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: var(--muted); padding: 25px;">
                                        No student attendance data found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("open");
}
</script>

</body>
</html>