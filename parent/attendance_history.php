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
            attendance.id AS attendance_id,
            students.student_id,
            students.fullname,
            classes.class_name,
            classes.section,
            attendance.attendance_date,
            attendance.status,
            attendance.remark,
            (
                SELECT ac.status
                FROM attendance_correction ac
                WHERE ac.attendance_id = attendance.id
                ORDER BY ac.id DESC
                LIMIT 1
            ) AS correction_status
        FROM students
        INNER JOIN attendance
        ON students.id = attendance.student_id
        LEFT JOIN classes
        ON students.class_id = classes.id
        WHERE students.parent_id=?
        ORDER BY attendance.attendance_date DESC";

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
    <title>Attendance History - Smart School</title>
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
                <a href="child_attendance.php">
                    <span class="menu-icon">📊</span>
                    Child Attendance
                </a>
            </li>
            <li>
                <a href="attendance_history.php" class="active">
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
                    <h2>Attendance History</h2>
                    <p>Past attendance records for your children</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Attendance History</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Detailed record of each attendance entry recorded by teachers.</p>
                </div>
                <div>
                    <a href="attendance_correction.php" class="crud-btn crud-btn-primary" style="margin-right: 8px;">Request Correction</a>
                    <a href="child_attendance.php" class="crud-btn crud-btn-secondary">View Summary</a>
                </div>
            </div>

            <div class="crud-card">
                <div class="crud-card-header">
                    <h3>Detailed Records</h3>
                </div>
                <div class="crud-card-body crud-table-wrap">
                    <table class="crud-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Class</th>
                                <th>Status</th>
                                <th>Remark</th>
                                <th>Correction</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php $cls = trim(($row["class_name"] ?? "") . " " . ($row["section"] ?? "")); ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row["attendance_date"]); ?></td>
                                    <td><strong><?php echo htmlspecialchars($row["student_id"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row["fullname"]); ?></td>
                                    <td><?php echo htmlspecialchars($cls !== "" ? $cls : "—"); ?></td>
                                    <td>
                                        <?php if ($row["status"] == "Present"): ?>
                                            <span class="badge badge-success">Present</span>
                                        <?php elseif ($row["status"] == "Absent"): ?>
                                            <span class="badge badge-danger">Absent</span>
                                        <?php elseif ($row["status"] == "Late"): ?>
                                            <span class="badge badge-warning">Late</span>
                                        <?php else: ?>
                                            <span class="badge badge-info"><?php echo htmlspecialchars($row["status"]); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row["remark"] ?: "—"); ?></td>
                                    <td>
                                        <?php if (($row["correction_status"] ?? "") === "Pending"): ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php elseif (($row["correction_status"] ?? "") === "Approved"): ?>
                                            <span class="badge badge-success">Approved</span>
                                        <?php else: ?>
                                            <a class="crud-btn crud-btn-edit" href="attendance_correction.php?attendance_id=<?php echo (int)$row["attendance_id"]; ?>">
                                                Request Correction
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: var(--muted); padding: 25px;">
                                        No attendance history records found.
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