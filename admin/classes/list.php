<?php
session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; } 
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') { header('Location: ../../auth/login.php'); exit; }
require_once '../../config/database.php';
$active_menu='classes'; $page_title='Classes'; $page_subtitle='Manage classes and sections';
$result = mysqli_query(
    $conn,
    "SELECT c.*, t.teacherid AS teacher_code, t.fullname AS teacher_name
     FROM classes c
     LEFT JOIN teacher t ON c.class_teacher = t.id
     ORDER BY CAST(REPLACE(c.class_name, 'Class ', '') AS UNSIGNED), c.class_name, c.section"
);
if (!$result) die('Database error: ' . htmlspecialchars(mysqli_error($conn)));
?>
<?php include '../includes/page_start.php'; ?>
<div class="crud-toolbar"><div><h1 style="font-size:25px;margin:0 0 5px;">Classes</h1><p style="margin:0;color:var(--muted);font-size:13px;">Manage classes, sections, and assigned teachers</p></div><a href="add.php" class="crud-btn crud-btn-primary">+ Add Class</a></div>
<?php if(isset($_GET['success'])): ?><div class="crud-alert crud-alert-success"><?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>
<?php if(isset($_GET['error'])): ?><div class="crud-alert crud-alert-danger"><?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
<div class="crud-card"><div class="crud-card-header"><h3>All Classes</h3><span style="font-size:12px;color:var(--muted);">Total: <?= mysqli_num_rows($result) ?></span></div><div class="crud-card-body crud-table-wrap">
<?php if(mysqli_num_rows($result)===0): ?><div class="empty-state">No classes found. Click <b>+ Add Class</b> to create the first record.</div><?php else: ?>
<table class="crud-table"><thead><tr><th>Class</th><th>Section</th><th>Class Teacher</th><th>Created</th><th>Action</th></tr></thead><tbody>
<?php while($row=mysqli_fetch_assoc($result)): ?><tr><td><strong><?= htmlspecialchars((string)($row["class_name"] ?? "")) ?></strong></td><td><?= htmlspecialchars((string)($row["section"] ?? "")) ?></td><td><?php if(!empty($row["teacher_name"])): ?><span class="badge badge-info"><?= htmlspecialchars($row["teacher_code"] . " - " . $row["teacher_name"]) ?></span><?php else: ?><span style="color:var(--muted);">Unassigned</span><?php endif; ?></td><td><?= htmlspecialchars((string)($row["created_at"] ?? "")) ?></td><td><div class="action-buttons"><a class="crud-btn crud-btn-edit" href="edit.php?id=<?= (int)$row['id'] ?>">Edit / Assign</a><a class="crud-btn crud-btn-delete" href="delete.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Delete this record? This action cannot be undone.');">Delete</a></div></td></tr><?php endwhile; ?>
</tbody></table><?php endif; ?></div></div>
<?php include '../includes/footer.php'; ?>
