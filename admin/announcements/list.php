<?php
session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; } 
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') { header('Location: ../../auth/login.php'); exit; }
require_once '../../config/database.php';
$active_menu='announcements'; $page_title='Announcements'; $page_subtitle='Manage announcements';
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
if (!$result) die('Database error: ' . htmlspecialchars(mysqli_error($conn)));
?>
<?php include '../includes/page_start.php'; ?>
<div class="crud-toolbar"><div><h1 style="font-size:25px;margin:0 0 5px;">Announcements</h1><p style="margin:0;color:var(--muted);font-size:13px;">Manage all school announcements (Admin &amp; Teachers)</p></div><a href="add.php" class="crud-btn crud-btn-primary">+ Add Announcement</a></div>
<?php if(isset($_GET['success'])): ?><div class="crud-alert crud-alert-success"><?= htmlspecialchars($_GET['success']) ?></div><?php endif; ?>
<?php if(isset($_GET['error'])): ?><div class="crud-alert crud-alert-danger"><?= htmlspecialchars($_GET['error']) ?></div><?php endif; ?>
<div class="crud-card"><div class="crud-card-header"><h3>All Announcements</h3><span style="font-size:12px;color:var(--muted);">Total: <?= mysqli_num_rows($result) ?></span></div><div class="crud-card-body crud-table-wrap">
<?php if(mysqli_num_rows($result)===0): ?><div class="empty-state">No announcements found. Click <b>+ Add Announcement</b> to create the first record.</div><?php else: ?>
<table class="crud-table"><thead><tr><th>Title</th><th>Description</th><th>Posted By</th><th>Created</th><th>Action</th></tr></thead><tbody>
<?php while($row=mysqli_fetch_assoc($result)): ?><tr><td><strong><?= htmlspecialchars((string)($row["title"] ?? "")) ?></strong></td><td><?= nl2br(htmlspecialchars((string)($row["description"] ?? ""))) ?></td><td><span class="badge <?= ($row["created_by_role"] ?? 'admin') === 'teacher' ? 'badge-info' : 'badge-success' ?>"><?= htmlspecialchars(ucfirst((string)($row["created_by_role"] ?? "admin"))) ?></span> <?= htmlspecialchars((string)($row["author_name"] ?? "Admin")) ?></td><td><?= htmlspecialchars((string)($row["created_at"] ?? "")) ?></td><td><div class="action-buttons"><a class="crud-btn crud-btn-edit" href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a><a class="crud-btn crud-btn-delete" href="delete.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Delete this record? This action cannot be undone.');">Delete</a></div></td></tr><?php endwhile; ?>
</tbody></table><?php endif; ?></div></div>
<?php include '../includes/footer.php'; ?>
