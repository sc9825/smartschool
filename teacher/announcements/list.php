<?php
session_start(); if (isset($_SESSION['teacher_user_id'])) { $_SESSION['user_id'] = $_SESSION['teacher_user_id']; $_SESSION['login_id'] = $_SESSION['teacher_login_id']; $_SESSION['user_type'] = 'teacher'; $_SESSION['fullname'] = $_SESSION['teacher_fullname']; } if(!isset($_SESSION['user_id'])||($_SESSION['user_type']??'')!=='teacher'){header('Location: ../../auth/login.php');exit;}require_once '../../config/database.php';$teacher_id=(int)$_SESSION['user_id'];$page_title='Announcements';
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
                <a href="add.php">
                    <span class="menu-icon">📢</span>
                    Create Announcement
                </a>
            </li>
            <li>
                <a href="list.php" class="active">
                    <span class="menu-icon">🗒️</span>
                    Announcements
                </a>
            </li>
            <li>
                <a href="../notices/list.php">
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
                    <h2>Announcements</h2>
                    <p>Manage your announcements</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Announcements</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Create and manage announcements for the school.</p>
                </div>
                <a class="crud-btn crud-btn-primary" href="add.php">+ Create Announcement</a>
            </div>

            <?php if (isset($_GET["success"])): ?>
            <div class="crud-alert crud-alert-success">
                <?php echo htmlspecialchars($_GET["success"]); ?>
            </div>
            <?php endif; ?>

            <?php if (isset($_GET["error"])): ?>
            <div class="crud-alert crud-alert-danger">
                <?php echo htmlspecialchars($_GET["error"]); ?>
            </div>
            <?php endif; ?>

            <div class="crud-card">
                <div class="crud-card-header">
                    <h3>All Announcements</h3>
                </div>
                <div class="crud-card-body crud-table-wrap">
                    <table class="crud-table">
                        <thead>
                            <tr>
                                <th style="width: 22%;">Title</th>
                                <th style="width: 34%;">Description</th>
                                <th style="width: 16%;">Posted By</th>
                                <th style="width: 15%;">Created</th>
                                <th style="width: 13%;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                <?php while ($r = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($r["title"]); ?></strong></td>
                                    <td><?php echo nl2br(htmlspecialchars($r["description"])); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($r["created_by_role"] ?? 'admin') === 'teacher' ? 'badge-info' : 'badge-success'; ?>">
                                            <?php echo htmlspecialchars(ucfirst($r["created_by_role"] ?? 'admin')); ?>
                                        </span>
                                        <div style="margin-top:4px;font-size:11px;color:var(--muted);">
                                            <?php echo htmlspecialchars($r["author_name"] ?? 'Admin'); ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($r["created_at"]); ?></td>
                                    <td>
                                        <?php if (($r["created_by_role"] ?? '') === 'teacher' && (int)$r["created_by"] === $teacher_id): ?>
                                        <div class="action-buttons">
                                            <a class="crud-btn crud-btn-edit" href="edit.php?id=<?php echo $r["id"]; ?>">Edit</a>
                                            <a class="crud-btn crud-btn-delete" href="delete.php?id=<?php echo $r["id"]; ?>" onclick="return confirm('Delete this announcement?')">Delete</a>
                                        </div>
                                        <?php else: ?>
                                            <span style="color:var(--muted);">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; color: var(--muted); padding: 25px;">
                                        No announcements found.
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