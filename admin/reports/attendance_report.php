<?php
session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; }
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') { header('Location: ../../auth/login.php'); exit; }
require_once '../../config/database.php';
$active_menu = 'reports';
$page_title = 'Attendance Report';
$page_subtitle = 'Attendance summary by student and class';

$class_id = (int)($_GET['class_id'] ?? 0);

$classes_res = mysqli_query(
    $conn,
    "SELECT id, class_name, section
     FROM classes
     ORDER BY CAST(REPLACE(class_name, 'Class ', '') AS UNSIGNED), class_name, section"
);
$classes_list = $classes_res ? mysqli_fetch_all($classes_res, MYSQLI_ASSOC) : [];

$sql = "SELECT s.student_id, s.fullname, c.class_name, c.section,
               COUNT(a.id) total_days,
               SUM(a.status='Present') present_days,
               SUM(a.status='Absent') absent_days,
               SUM(a.status='Late') late_days
        FROM students s
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN attendance a ON s.id = a.student_id";
if ($class_id > 0) {
    $sql .= " WHERE s.class_id = ?";
}
$sql .= " GROUP BY s.id ORDER BY CAST(REPLACE(COALESCE(c.class_name, ''), 'Class ', '') AS UNSIGNED), c.class_name, c.section, s.fullname";

$stmt = mysqli_prepare($conn, $sql);
if ($class_id > 0) {
    mysqli_stmt_bind_param($stmt, 'i', $class_id);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (!$result) die('Database error: ' . htmlspecialchars(mysqli_error($conn)));
?>
<?php include '../includes/page_start.php'; ?>
<div class="crud-toolbar">
    <div><h1 style="font-size:25px;margin:0 0 5px;">Attendance Report</h1><p style="margin:0;color:var(--muted);font-size:13px;">Attendance summary for students, filterable by class.</p></div>
    <button class="crud-btn crud-btn-primary" onclick="window.print()">Print Report</button>
</div>
<div class="crud-card">
    <div class="crud-card-header">
        <h3>Attendance Summary</h3>
        <form method="GET" style="display:flex;align-items:center;gap:8px;">
            <label for="class_filter" style="font-size:12px;font-weight:600;">Filter by Class:</label>
            <select name="class_id" id="class_filter" onchange="this.form.submit()" style="padding:7px 10px;border:1px solid #e5e7eb;border-radius:8px;font-size:12px;background:#fff;">
                <option value="0">All Classes</option>
                <?php foreach ($classes_list as $cls): ?>
                    <option value="<?= (int)$cls['id'] ?>" <?= ((int)$cls['id'] === $class_id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cls['class_name'] . ' ' . $cls['section']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if ($class_id > 0): ?>
                <a href="attendance_report.php" class="crud-btn crud-btn-secondary">Reset</a>
            <?php endif; ?>
        </form>
    </div>
    <div class="crud-card-body crud-table-wrap">
        <table class="crud-table">
            <thead><tr><th>Student ID</th><th>Name</th><th>Class</th><th>Total Days</th><th>Present</th><th>Absent</th><th>Late</th><th>Percentage</th></tr></thead>
            <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($r = mysqli_fetch_assoc($result)): ?>
                <?php
                $total = (int)$r['total_days'];
                $present = (int)$r['present_days'];
                $pct = $total ? round($present / $total * 100) : 0;
                $cls_text = trim(($r['class_name'] ?? '') . ' ' . ($r['section'] ?? ''));
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($r['student_id']) ?></strong></td>
                    <td><?= htmlspecialchars($r['fullname']) ?></td>
                    <td><?= htmlspecialchars($cls_text !== '' ? $cls_text : '—') ?></td>
                    <td><?= $total ?></td>
                    <td><?= $present ?></td>
                    <td><?= (int)$r['absent_days'] ?></td>
                    <td><?= (int)$r['late_days'] ?></td>
                    <td><strong><?= $pct ?>%</strong></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:25px;">No students found for the selected class.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
