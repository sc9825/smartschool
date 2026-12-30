<?php
session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; }
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') { header('Location: ../../auth/login.php'); exit; }
require_once '../../config/database.php';
$active_menu = 'classes';
$page_title = 'Edit Class';
$page_subtitle = 'Update class information and assigned teacher';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) { header('Location: list.php?error=' . urlencode('Invalid ID')); exit; }

$stmt = mysqli_prepare($conn, 'SELECT * FROM classes WHERE id=?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$r = mysqli_stmt_get_result($stmt);
$old = mysqli_fetch_assoc($r);
if (!$old) { header('Location: list.php?error=' . urlencode('Record not found')); exit; }

$teachers_res = mysqli_query($conn, "SELECT id, teacherid, fullname, subject FROM teacher ORDER BY fullname");
$teachers = $teachers_res ? mysqli_fetch_all($teachers_res, MYSQLI_ASSOC) : [];

$form = [
    'class_name' => $old['class_name'] ?? '',
    'section' => $old['section'] ?? '',
    'class_teacher' => (string)($old['class_teacher'] ?? ''),
];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $k => $v) {
        $form[$k] = trim($_POST[$k] ?? '');
    }
    if ($form['class_name'] === '' || $form['section'] === '') {
        $message = 'Please fill all required fields.';
    } else {
        $ct = ($form['class_teacher'] !== '' && (int)$form['class_teacher'] > 0) ? (int)$form['class_teacher'] : null;
        $sql = "UPDATE classes SET class_name=?, section=?, class_teacher=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            $message = mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt, 'ssii', $form['class_name'], $form['section'], $ct, $id);
            if (mysqli_stmt_execute($stmt)) {
                header('Location: list.php?success=' . urlencode('Record updated successfully'));
                exit;
            }
            $message = mysqli_stmt_error($stmt);
        }
    }
}
?>
<?php include '../includes/page_start.php'; ?>
<div class="crud-toolbar">
    <div><h1 style="font-size:25px;margin:0 0 5px;">Edit Class</h1><p style="margin:0;color:var(--muted);font-size:13px;">Update class details and assign a class teacher.</p></div>
    <a href="list.php" class="crud-btn crud-btn-secondary">← Back</a>
</div>
<div class="crud-card">
    <div class="crud-card-header"><h3>Class Information</h3></div>
    <div class="crud-card-body">
        <?php if ($message): ?><div class="crud-alert crud-alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="crud-form-grid">
                <div class="crud-field"><label>Class Name *</label><input type="text" name="class_name" value="<?= htmlspecialchars($form['class_name']) ?>" required></div>
                <div class="crud-field"><label>Section *</label><input type="text" name="section" value="<?= htmlspecialchars($form['section']) ?>" required></div>
                <div class="crud-field full">
                    <label>Assign Class Teacher</label>
                    <select name="class_teacher">
                        <option value="">-- Unassigned --</option>
                        <?php foreach ($teachers as $t): ?>
                            <option value="<?= (int)$t['id'] ?>" <?= ((string)$t['id'] === $form['class_teacher']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['teacherid'] . ' - ' . $t['fullname'] . (!empty($t['subject']) ? ' (' . $t['subject'] . ')' : '')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="crud-actions">
                <button class="crud-btn crud-btn-primary" type="submit">Update</button>
                <a class="crud-btn crud-btn-secondary" href="list.php">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
