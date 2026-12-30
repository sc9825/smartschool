<?php
session_start(); if (isset($_SESSION['teacher_user_id'])) { $_SESSION['user_id'] = $_SESSION['teacher_user_id']; $_SESSION['login_id'] = $_SESSION['teacher_login_id']; $_SESSION['user_type'] = 'teacher'; $_SESSION['fullname'] = $_SESSION['teacher_fullname']; } 

if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['user_type'] ?? '') !== 'teacher'
) {
    header('Location: ../../auth/login.php');
    exit;
}

require_once '../../config/database.php';

$message = '';
$title = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || $description === '') {
        $message = 'Title and description are required.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO announcements (created_by, created_by_role, title, description) VALUES (?, 'teacher', ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iss', $_SESSION['user_id'], $title, $description);

        if (mysqli_stmt_execute($stmt)) {
            header('Location: list.php?success=' . urlencode('Announcement created successfully'));
            exit;
        }

        $message = mysqli_stmt_error($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Announcement - Smart School</title>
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
                <a href="add.php" class="active">
                    <span class="menu-icon">📢</span>
                    Create Announcement
                </a>
            </li>
            <li>
                <a href="list.php">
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
                    <h2>Create Announcement</h2>
                    <p>Publish an announcement to the school</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Create Announcement</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Fill in the form to publish a new announcement.</p>
                </div>
                <a class="crud-btn crud-btn-secondary" href="list.php">← Back to Announcements</a>
            </div>

            <div class="crud-card" style="max-width: 800px;">
                <div class="crud-card-header">
                    <h3>Announcement Form</h3>
                </div>
                <div class="crud-card-body">
                    <?php if ($message): ?>
                    <div class="crud-alert crud-alert-danger">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="crud-form-grid">
                            <div class="crud-field full">
                                <label for="announcement_title">Title *</label>
                                <input
                                    type="text"
                                    id="announcement_title"
                                    name="title"
                                    value="<?php echo htmlspecialchars($title); ?>"
                                    placeholder="Enter announcement title"
                                    required>
                            </div>
                            <div class="crud-field full">
                                <label for="announcement_desc">Description *</label>
                                <textarea
                                    id="announcement_desc"
                                    name="description"
                                    placeholder="Enter detailed announcement message"
                                    required><?php echo htmlspecialchars($description); ?></textarea>
                            </div>
                        </div>
                        <div class="crud-actions">
                            <button type="submit" class="crud-btn crud-btn-primary">Publish</button>
                            <a class="crud-btn crud-btn-secondary" href="list.php">Cancel</a>
                        </div>
                    </form>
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