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

$result = mysqli_query(
    $conn,
    "SELECT a.*,
            CASE
                WHEN a.created_by_role = 'teacher' THEN COALESCE(t.fullname, 'Teacher')
                ELSE COALESCE(ad.fullname, 'Admin')
            END AS author_name
     FROM announcements a
     LEFT JOIN admin ad ON a.created_by_role = 'admin' AND a.created_by = ad.id
     LEFT JOIN teacher t ON a.created_by_role = 'teacher' AND a.created_by = t.id
     ORDER BY a.created_at DESC, a.id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - Smart School</title>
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
                <a href="announcements.php" class="active">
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
                    <h2>Announcements</h2>
                    <p>Official school updates and circulars</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">School Announcements</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Important school announcements and notices.</p>
                </div>
            </div>

            <div style="display: flex; flex-direction: column; gap: 18px; max-width: 900px;">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="dashboard-card">
                        <div class="card-header">
                            <div>
                                <h3 style="margin-bottom:4px;"><?php echo htmlspecialchars($row["title"]); ?></h3>
                                <span class="badge <?php echo ($row["created_by_role"] ?? 'admin') === 'teacher' ? 'badge-info' : 'badge-success'; ?>">
                                    <?php echo htmlspecialchars(ucfirst($row["created_by_role"] ?? 'admin')); ?>
                                </span>
                                <span style="font-size: 11px; color: var(--muted); margin-left: 6px;">
                                    By <?php echo htmlspecialchars($row["author_name"] ?? 'School'); ?>
                                </span>
                            </div>
                            <span style="font-size: 11px; color: var(--muted);"><?php echo htmlspecialchars($row["created_at"]); ?></span>
                        </div>
                        <div class="card-body">
                            <p style="font-size: 13px; line-height: 1.6; margin: 0; color: var(--text);">
                                <?php echo nl2br(htmlspecialchars($row["description"])); ?>
                            </p>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="dashboard-card">
                        <div class="card-body" style="text-align: center; color: var(--muted); padding: 30px;">
                            No announcements found.
                        </div>
                    </div>
                <?php endif; ?>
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