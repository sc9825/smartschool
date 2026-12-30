<?php
session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; }
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') { header('Location: ../../auth/login.php'); exit; }
require_once '../../config/database.php';
$active_menu = 'classes';
$page_title = 'Add Class';
$page_subtitle = 'Create a new class record';
$form = ['class_name' => '', 'section' => '', 'class_teacher' => ''];
$message = '';

$teachers_res = mysqli_query($conn, "SELECT id, teacherid, fullname, subject FROM teacher ORDER BY fullname");
$teachers = $teachers_res ? mysqli_fetch_all($teachers_res, MYSQLI_ASSOC) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $k => $v) {
        $form[$k] = trim($_POST[$k] ?? '');
    }
    if ($form['class_name'] === '' || $form['section'] === '') {
        $message = 'Please fill all required fields.';
    } else {
        $ct = ($form['class_teacher'] !== '' && (int)$form['class_teacher'] > 0) ? (int)$form['class_teacher'] : null;
        $sql = "INSERT INTO classes (class_name, section, class_teacher) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            $message = mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param($stmt, 'ssi', $form['class_name'], $form['section'], $ct);
            if (mysqli_stmt_execute($stmt)) {
                header('Location: list.php?success=' . urlencode('Class added successfully'));
                exit;
            }
            $message = mysqli_stmt_error($stmt);
        }
    }
}
?>
<?php include '../includes/page_start.php'; ?>
<div class="crud-toolbar">
    <div><h1 style="font-size:25px;margin:0 0 5px;">Add Class</h1><p style="margin:0;color:var(--muted);font-size:13px;">Create a new class and assign a class teacher.</p></div>
    <a href="list.php" class="crud-btn crud-btn-secondary">← Back</a>
</div>
<div class="crud-card">
    <div class="crud-card-header"><h3>Class Information</h3></div>
    <div class="crud-card-body">
        <?php if ($message): ?><div class="crud-alert crud-alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <form method="post">
            <div class="crud-form-grid">
                <div class="crud-field"><label>Class Name *</label><input type="text" name="class_name" value="<?= htmlspecialchars($form['class_name']) ?>" placeholder="e.g. Class 1" required></div>
                <div class="crud-field"><label>Section *</label><input type="text" name="section" value="<?= htmlspecialchars($form['section']) ?>" placeholder="e.g. A" required></div>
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
                <button class="crud-btn crud-btn-primary" type="submit">Save</button>
                <a class="crud-btn crud-btn-secondary" href="list.php">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
