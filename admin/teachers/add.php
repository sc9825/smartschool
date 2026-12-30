<?php
session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; }
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') { header('Location: ../../auth/login.php'); exit; }
require_once '../../config/database.php';
$active_menu = 'teachers';
$page_title = 'Add Teacher';
$page_subtitle = 'Create a new teacher record and assign classes';

$form = ['teacherid' => '', 'fullname' => '', 'email' => '', 'phone' => '', 'subject' => ''];
$selected_classes = [];
$message = '';

$classes_res = mysqli_query(
    $conn,
    "SELECT c.id, c.class_name, c.section, c.class_teacher, t.fullname AS teacher_name
     FROM classes c
     LEFT JOIN teacher t ON c.class_teacher = t.id
     ORDER BY CAST(REPLACE(c.class_name, 'Class ', '') AS UNSIGNED), c.class_name, c.section"
);
$all_classes = $classes_res ? mysqli_fetch_all($classes_res, MYSQLI_ASSOC) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $k => $v) {
        $form[$k] = trim($_POST[$k] ?? '');
    }
    $selected_classes = array_map('intval', $_POST['class_ids'] ?? []);
    $raw_pass = trim($_POST['password'] ?? '');
    $pass_hash = password_hash($raw_pass !== '' ? $raw_pass : 'teacher@123', PASSWORD_DEFAULT);

    if ($form['teacherid'] === '' || $form['fullname'] === '') {
        $message = 'Please fill all required fields.';
    } else {
        $sql = "INSERT INTO teacher (teacherid, pass, fullname, email, phone, subject) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if (!$stmt) {
            $message = mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param(
                $stmt,
                'ssssss',
                $form['teacherid'],
                $pass_hash,
                $form['fullname'],
                $form['email'],
                $form['phone'],
                $form['subject']
            );
            if (mysqli_stmt_execute($stmt)) {
                $new_teacher_id = mysqli_insert_id($conn);
                if (!empty($selected_classes)) {
                    $assign_stmt = mysqli_prepare($conn, "UPDATE classes SET class_teacher = ? WHERE id = ?");
                    foreach ($selected_classes as $cid) {
                        if ($cid > 0) {
                            mysqli_stmt_bind_param($assign_stmt, 'ii', $new_teacher_id, $cid);
                            mysqli_stmt_execute($assign_stmt);
                        }
                    }
                }
                header('Location: list.php?success=' . urlencode('Teacher added successfully'));
                exit;
            }
            $message = (mysqli_errno($conn) === 1062)
                ? 'Teacher ID already exists. Please use a different Teacher ID.'
                : mysqli_stmt_error($stmt);
        }
    }
}
?>
<?php include '../includes/page_start.php'; ?>
<div class="crud-toolbar">
    <div><h1 style="font-size:25px;margin:0 0 5px;">Add Teacher</h1><p style="margin:0;color:var(--muted);font-size:13px;">Create a new teacher and optionally assign classes.</p></div>
    <a href="list.php" class="crud-btn crud-btn-secondary">← Back</a>
</div>
<div class="crud-card">
    <div class="crud-card-header"><h3>Teacher Information</h3></div>
    <div class="crud-card-body">
        <?php if ($message): ?><div class="crud-alert crud-alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
        <form method="post">
            <div class="crud-form-grid">
                <div class="crud-field"><label>Teacher ID *</label><input type="text" name="teacherid" value="<?= htmlspecialchars($form['teacherid']) ?>" required></div>
                <div class="crud-field"><label>Full Name *</label><input type="text" name="fullname" value="<?= htmlspecialchars($form['fullname']) ?>" required></div>
                <div class="crud-field"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($form['email']) ?>"></div>
                <div class="crud-field"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($form['phone']) ?>"></div>
                <div class="crud-field"><label>Subject</label><input type="text" name="subject" value="<?= htmlspecialchars($form['subject']) ?>"></div>
                <div class="crud-field"><label>Password</label><input type="password" name="password" placeholder="Leave blank for default: teacher@123"></div>
                <div class="crud-field full">
                    <label>Assign Classes</label>
                    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:10px;padding:12px;border:1px solid #e5e7eb;border-radius:10px;background:#fafbff;">
                        <?php foreach ($all_classes as $cls): ?>
                            <?php $cid = (int)$cls['id']; $checked = in_array($cid, $selected_classes, true); ?>
                            <label style="display:flex;align-items:flex-start;gap:8px;font-weight:500;font-size:12px;cursor:pointer;">
                                <input type="checkbox" name="class_ids[]" value="<?= $cid ?>" <?= $checked ? 'checked' : '' ?> style="width:auto;margin-top:2px;">
                                <span>
                                    <strong><?= htmlspecialchars($cls['class_name'] . ' ' . $cls['section']) ?></strong>
                                    <?php if (!empty($cls['teacher_name'])): ?>
                                        <br><small style="color:var(--muted);">Currently: <?= htmlspecialchars($cls['teacher_name']) ?></small>
                                    <?php endif; ?>
                                </span>
                            </label>
                        <?php endforeach; ?>
                        <?php if (empty($all_classes)): ?>
                            <span style="color:var(--muted);font-size:12px;">No classes created yet.</span>
                        <?php endif; ?>
                    </div>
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
