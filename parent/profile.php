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

$id = $_SESSION["user_id"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM parent WHERE id=?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$parent = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Profile - Smart School</title>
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
                <a href="profile.php" class="active">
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
                    <h2>My Profile</h2>
                    <p>View your parent account information</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Profile Details</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Manage and view your parent account information.</p>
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
                                <th style="width: 220px;">Parent ID</th>
                                <td><?php echo htmlspecialchars($parent["parentid"] ?? ""); ?></td>
                            </tr>
                            <tr>
                                <th>Full Name</th>
                                <td><?php echo htmlspecialchars($parent["fullname"] ?? ""); ?></td>
                            </tr>
                            <tr>
                                <th>Email Address</th>
                                <td><?php echo htmlspecialchars($parent["email"] ?? ""); ?></td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td><?php echo htmlspecialchars($parent["phone"] ?? ""); ?></td>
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