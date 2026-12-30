<?php

session_start(); if (isset($_SESSION['teacher_user_id'])) { $_SESSION['user_id'] = $_SESSION['teacher_user_id']; $_SESSION['login_id'] = $_SESSION['teacher_login_id']; $_SESSION['user_type'] = 'teacher'; $_SESSION['fullname'] = $_SESSION['teacher_fullname']; } 

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_type"] != "teacher"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

$id = $_SESSION["user_id"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM teacher WHERE id=?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$teacher = mysqli_fetch_assoc($result);

$cls_stmt = mysqli_prepare(
    $conn,
    "SELECT class_name, section
     FROM classes
     WHERE class_teacher = ?
     ORDER BY CAST(REPLACE(class_name, 'Class ', '') AS UNSIGNED), class_name, section"
);
mysqli_stmt_bind_param($cls_stmt, "i", $id);
mysqli_stmt_execute($cls_stmt);
$cls_res = mysqli_stmt_get_result($cls_stmt);
$assigned_classes = [];
while ($crow = mysqli_fetch_assoc($cls_res)) {
    $assigned_classes[] = trim($crow["class_name"] . " " . $crow["section"]);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Profile - Smart School</title>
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
                <span>Teacher Portal</span>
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
                <a href="profile.php" class="active">
                    <span class="menu-icon">👤</span>
                    My Profile
                </a>
            </li>
            <li>
                <a href="attendance/mark.php">
                    <span class="menu-icon">✓</span>
                    Mark Attendance
                </a>
            </li>
            <li>
                <a href="attendance/history.php">
                    <span class="menu-icon">📊</span>
                    Attendance History
                </a>
            </li>
            <li>
                <a href="correction/list.php">
                    <span class="menu-icon">↻</span>
                    Corrections
                </a>
            </li>
        </ul>

        <div class="sidebar-section">Communication</div>
        <ul class="sidebar-menu">
            <li>
                <a href="announcements/add.php">
                    <span class="menu-icon">📢</span>
                    Create Announcement
                </a>
            </li>
            <li>
                <a href="announcements/list.php">
                    <span class="menu-icon">🗒️</span>
                    Announcements
                </a>
            </li>
            <li>
                <a href="notices/list.php">
                    <span class="menu-icon">🔔</span>
                    Notices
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
                    <h2>My Profile</h2>
                    <p>View your profile details</p>
                </div>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION["fullname"] ?? "T", 0, 1)); ?>
                </div>
                <div class="user-info">
                    <strong><?php echo htmlspecialchars($_SESSION["fullname"] ?? "Teacher"); ?></strong>
                    <span>Teacher</span>
                </div>
            </div>
        </header>

        <section class="dashboard-content">
            <div class="crud-toolbar">
                <div>
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Profile Details</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Manage and view your teacher account information.</p>
                </div>
            </div>

            <div class="dashboard-card" style="max-width: 800px;">
                <div class="card-header">
                    <h3>Personal Information</h3>
                </div>
                <div class="card-body">
                    <table class="dashboard-table">
                        <tbody>
                            <tr>
                                <th style="width: 220px;">Teacher ID</th>
                                <td><?php echo htmlspecialchars($teacher["teacherid"] ?? ""); ?></td>
                            </tr>
                            <tr>
                                <th>Full Name</th>
                                <td><?php echo htmlspecialchars($teacher["fullname"] ?? ""); ?></td>
                            </tr>
                            <tr>
                                <th>Email Address</th>
                                <td><?php echo htmlspecialchars($teacher["email"] ?? ""); ?></td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td><?php echo htmlspecialchars($teacher["phone"] ?? ""); ?></td>
                            </tr>
                            <tr>
                                <th>Assigned Subject</th>
                                <td><?php echo htmlspecialchars($teacher["subject"] ?? ""); ?></td>
                            </tr>
                            <tr>
                                <th>Assigned Classes</th>
                                <td>
                                    <?php if (!empty($assigned_classes)): ?>
                                        <?php foreach ($assigned_classes as $ac): ?>
                                            <span class="badge badge-info" style="margin-right: 6px;"><?php echo htmlspecialchars($ac); ?></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span style="color: var(--muted);">No class assigned yet</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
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