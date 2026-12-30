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

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT * FROM announcements WHERE id=? AND created_by=? AND created_by_role='teacher'");
mysqli_stmt_bind_param($stmt, 'ii', $id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$r = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($r);

if (!$row) {
    header('Location:list.php?error=' . urlencode('Announcement not found'));
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || $description === '') {
        $message = 'Title and description are required.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE announcements SET title=?, description=? WHERE id=? AND created_by=? AND created_by_role='teacher'");
        mysqli_stmt_bind_param($stmt, 'ssii', $title, $description, $id, $_SESSION['user_id']);

        if (mysqli_stmt_execute($stmt)) {
            header('Location:list.php?success=' . urlencode('Announcement updated successfully'));
            exit;
        }

        $message = mysqli_stmt_error($stmt);
    }
} else {
    $title = $row['title'];
    $description = $row['description'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Announcement - Smart School</title>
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
                    <h2>Edit Announcement</h2>
                    <p>Update announcement details</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Edit Announcement</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Modify details and save changes.</p>
                </div>
                <a class="crud-btn crud-btn-secondary" href="list.php">← Back to Announcements</a>
            </div>

            <div class="crud-card" style="max-width: 800px;">
                <div class="crud-card-header">
                    <h3>Edit Form</h3>
                </div>
                <div class="crud-card-body">
                    <?php if ($message): ?>
                    <div class="crud-alert crud-alert-danger">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                    <?php endif; ?>

                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <div class="crud-form-grid">
                            <div class="crud-field full">
                                <label for="edit_title">Title *</label>
                                <input
                                    type="text"
                                    id="edit_title"
                                    name="title"
                                    value="<?php echo htmlspecialchars($title); ?>"
                                    required>
                            </div>
                            <div class="crud-field full">
                                <label for="edit_desc">Description *</label>
                                <textarea
                                    id="edit_desc"
                                    name="description"
                                    required><?php echo htmlspecialchars($description); ?></textarea>
                            </div>
                        </div>
                        <div class="crud-actions">
                            <button type="submit" class="crud-btn crud-btn-primary">Update</button>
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