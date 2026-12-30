<?php

session_start(); if (isset($_SESSION['teacher_user_id'])) { $_SESSION['user_id'] = $_SESSION['teacher_user_id']; $_SESSION['login_id'] = $_SESSION['teacher_login_id']; $_SESSION['user_type'] = 'teacher'; $_SESSION['fullname'] = $_SESSION['teacher_fullname']; }

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["user_type"] ?? "") !== "teacher"
) {
    header("Location: ../../auth/login.php");
    exit;
}

require_once "../../config/database.php";

$notice_type = trim($_GET["notice_type"] ?? "");
$allowed_types = ["General", "Academic", "Exam", "Holiday", "Event"];
if ($notice_type !== "" && !in_array($notice_type, $allowed_types, true)) {
    $notice_type = "";
}

if ($notice_type !== "") {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM notices WHERE notice_type = ? ORDER BY notice_date DESC, id DESC"
    );
    mysqli_stmt_bind_param($stmt, "s", $notice_type);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query(
        $conn,
        "SELECT * FROM notices ORDER BY notice_date DESC, id DESC"
    );
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Notices - Smart School</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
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
                <a href="../dashboard.php">
                    <span class="menu-icon">⌂</span>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="../profile.php">
                    <span class="menu-icon">👤</span>
                    My Profile
                </a>
            </li>
            <li>
                <a href="../attendance/mark.php">
                    <span class="menu-icon">✓</span>
                    Mark Attendance
                </a>
            </li>
            <li>
                <a href="../attendance/history.php">
                    <span class="menu-icon">📊</span>
                    Attendance History
                </a>
            </li>
            <li>
                <a href="../correction/list.php">
                    <span class="menu-icon">↻</span>
                    Corrections
                </a>
            </li>
        </ul>

        <div class="sidebar-section">Communication</div>
        <ul class="sidebar-menu">
            <li>
                <a href="../announcements/add.php">
                    <span class="menu-icon">📢</span>
                    Create Announcement
                </a>
            </li>
            <li>
                <a href="../announcements/list.php">
                    <span class="menu-icon">🗒️</span>
                    Announcements
                </a>
            </li>
            <li>
                <a href="list.php" class="active">
                    <span class="menu-icon">🔔</span>
                    Notices
                </a>
            </li>
        </ul>

        <div class="sidebar-bottom">
            <ul class="sidebar-menu">
                <li>
                    <a href="../../auth/logout.php" class="logout-link">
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
                    <h2>School Notices</h2>
                    <p>Important administrative notices, exam schedules, and holidays</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">School Notices</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Stay informed about school events, exams, holidays, and academic circulars.</p>
                </div>
                <div>
                    <a href="../dashboard.php" class="crud-btn crud-btn-secondary">← Back to Dashboard</a>
                </div>
            </div>

            <div class="dashboard-card" style="max-width: 960px;">
                <div class="card-header">
                    <h3>All Notices</h3>
                    <form method="GET" style="display:flex;align-items:center;gap:8px;">
                        <label for="notice_type_filter" style="font-size:12px;font-weight:600;">Filter by Type:</label>
                        <select name="notice_type" id="notice_type_filter" onchange="this.form.submit()" style="padding:6px 10px;border:1px solid var(--border);border-radius:8px;font-size:12px;background:#fff;">
                            <option value="">All Types</option>
                            <?php foreach ($allowed_types as $t): ?>
                                <option value="<?php echo htmlspecialchars($t); ?>" <?php echo $notice_type === $t ? "selected" : ""; ?>>
                                    <?php echo htmlspecialchars($t); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($notice_type !== ""): ?>
                            <a href="list.php" class="crud-btn crud-btn-secondary">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="card-body">
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($notice = mysqli_fetch_assoc($result)): ?>
                        <div class="notice-item" style="padding: 18px 0;">
                            <div class="notice-date">
                                <strong><?php echo date("d", strtotime($notice["notice_date"])); ?></strong>
                                <span><?php echo date("M", strtotime($notice["notice_date"])); ?></span>
                            </div>
                            <div class="notice-content" style="flex:1;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
                                    <h4 style="font-size: 15px; margin: 0;"><?php echo htmlspecialchars($notice["title"]); ?></h4>
                                    <?php if (!empty($notice["notice_type"])): ?>
                                        <span class="badge badge-info"><?php echo htmlspecialchars($notice["notice_type"]); ?></span>
                                    <?php endif; ?>
                                </div>
                                <p style="font-size: 13px; color: var(--text); line-height: 1.6; margin-bottom: 6px;">
                                    <?php echo nl2br(htmlspecialchars($notice["description"])); ?>
                                </p>
                                <small style="color: var(--muted); font-size: 11px;">
                                    Notice Date: <?php echo htmlspecialchars($notice["notice_date"]); ?>
                                </small>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; color: var(--muted); padding: 30px;">
                            No notices found.
                        </div>
                    <?php endif; ?>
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
