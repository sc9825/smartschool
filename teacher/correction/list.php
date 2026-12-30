<?php
session_start(); if (isset($_SESSION['teacher_user_id'])) { $_SESSION['user_id'] = $_SESSION['teacher_user_id']; $_SESSION['login_id'] = $_SESSION['teacher_login_id']; $_SESSION['user_type'] = 'teacher'; $_SESSION['fullname'] = $_SESSION['teacher_fullname']; } if(!isset($_SESSION['user_id'])||($_SESSION['user_type']??'')!=='teacher'){header('Location: ../../auth/login.php');exit;}require_once '../../config/database.php';
$teacher_id = (int)$_SESSION['user_id'];
$class_id = (int)($_GET['class_id'] ?? 0);

$classes_res = mysqli_query(
    $conn,
    "SELECT id, class_name, section, class_teacher
     FROM classes
     ORDER BY CAST(REPLACE(class_name, 'Class ', '') AS UNSIGNED), class_name, section"
);
$classes_list = $classes_res ? mysqli_fetch_all($classes_res, MYSQLI_ASSOC) : [];

$sql = "SELECT ac.*, a.attendance_date, a.status current_status,
               s.student_id, s.fullname, c.class_name, c.section
        FROM attendance_correction ac
        JOIN attendance a ON ac.attendance_id=a.id
        JOIN students s ON a.student_id=s.id
        LEFT JOIN classes c ON s.class_id=c.id";
if ($class_id > 0) {
    $sql .= " WHERE s.class_id = ?";
}
$sql .= " ORDER BY ac.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($class_id > 0) {
    mysqli_stmt_bind_param($stmt, 'i', $class_id);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Corrections - Smart School</title>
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
                <a href="list.php" class="active">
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
                    <h2>Attendance Corrections</h2>
                    <p>Review and process correction requests</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Attendance Corrections</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Approve or reject attendance correction requests.</p>
                </div>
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
                    <h3>Correction Requests</h3>
                    <form method="GET" style="display:flex;align-items:center;gap:8px;">
                        <label for="class_filter" style="font-size:12px;font-weight:600;">Filter by Class:</label>
                        <select name="class_id" id="class_filter" onchange="this.form.submit()" style="padding:6px 10px;border:1px solid var(--border);border-radius:8px;font-size:12px;background:#fff;">
                            <option value="0">All Classes</option>
                            <?php foreach ($classes_list as $cls): ?>
                                <?php
                                $label = trim($cls["class_name"] . " " . $cls["section"]);
                                if ((int)($cls["class_teacher"] ?? 0) === $teacher_id) {
                                    $label .= " (My Class)";
                                }
                                ?>
                                <option value="<?php echo (int)$cls["id"]; ?>" <?php echo ((int)$cls["id"] === $class_id) ? "selected" : ""; ?>>
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </div>
                <div class="crud-card-body crud-table-wrap">
                    <table class="crud-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Date</th>
                                <th>Current</th>
                                <th>Requested</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($r = mysqli_fetch_assoc($result)): ?>
                                <?php $cls_text = trim(($r['class_name'] ?? '') . ' ' . ($r['section'] ?? '')); ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($r['student_id'] . ' - ' . $r['fullname']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($cls_text !== '' ? $cls_text : '—'); ?></td>
                                    <td><?php echo htmlspecialchars($r['attendance_date']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $r['current_status'] == 'Present' ? 'badge-success' : ($r['current_status'] == 'Absent' ? 'badge-danger' : 'badge-warning'); ?>">
                                            <?php echo htmlspecialchars($r['current_status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $r['requested_status'] == 'Present' ? 'badge-success' : ($r['requested_status'] == 'Absent' ? 'badge-danger' : 'badge-warning'); ?>">
                                            <?php echo htmlspecialchars($r['requested_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($r['reason']); ?></td>
                                    <td>
                                        <?php if ($r['status'] === 'Approved'): ?>
                                            <span class="badge badge-success">Approved</span>
                                        <?php elseif ($r['status'] === 'Rejected'): ?>
                                            <span class="badge badge-danger">Rejected</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($r['status'] === 'Pending'): ?>
                                            <div class="action-buttons">
                                                <a class="crud-btn crud-btn-primary" href="action.php?id=<?php echo $r['id']; ?>&status=Approved<?php echo $class_id > 0 ? '&class_id=' . $class_id : ''; ?>">Approve</a>
                                                <a class="crud-btn crud-btn-delete" href="action.php?id=<?php echo $r['id']; ?>&status=Rejected<?php echo $class_id > 0 ? '&class_id=' . $class_id : ''; ?>">Reject</a>
                                            </div>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; color: var(--muted); padding: 25px;">
                                        No attendance correction requests found.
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