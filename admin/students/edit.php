<?php
session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; } 
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') { header('Location: ../../auth/login.php'); exit; }
require_once '../../config/database.php';
$active_menu='students'; $page_title='Edit Student'; $page_subtitle='Update student information';
$id=(int)($_GET['id'] ?? $_POST['id'] ?? 0);
if($id<=0){ header('Location: list.php?error='.urlencode('Invalid student ID')); exit; }
$stmt=mysqli_prepare($conn,'SELECT * FROM students WHERE id=?'); mysqli_stmt_bind_param($stmt,'i',$id); mysqli_stmt_execute($stmt); $result=mysqli_stmt_get_result($stmt); $student=mysqli_fetch_assoc($result);
if(!$student){ header('Location: list.php?error='.urlencode('Student not found')); exit; }
$message='';
$classes_res = mysqli_query($conn, "SELECT id, class_name, section FROM classes ORDER BY CAST(REPLACE(class_name, 'Class ', '') AS UNSIGNED), class_name, section");
$classes_list = $classes_res ? mysqli_fetch_all($classes_res, MYSQLI_ASSOC) : [];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $student_id=trim($_POST['student_id'] ?? ''); $fullname=trim($_POST['fullname'] ?? ''); $gender=trim($_POST['gender'] ?? ''); $dob=$_POST['dob'] ?? ''; $email=trim($_POST['email'] ?? ''); $phone=trim($_POST['phone'] ?? ''); $address=trim($_POST['address'] ?? ''); $class_id=trim($_POST['class_id'] ?? '');
    if($student_id==='' || $fullname==='') $message='Student ID and Full Name are required.';
    else { $cid_val = ($class_id !== '' && (int)$class_id > 0) ? (int)$class_id : null; $sql="UPDATE students SET student_id=?, fullname=?, gender=?, dob=NULLIF(?, ''), email=?, phone=?, address=?, class_id=? WHERE id=?"; $stmt=mysqli_prepare($conn,$sql); if(!$stmt) $message=mysqli_error($conn); else { mysqli_stmt_bind_param($stmt,'sssssssii',$student_id,$fullname,$gender,$dob,$email,$phone,$address,$cid_val,$id); if(mysqli_stmt_execute($stmt)){ header('Location: list.php?success='.urlencode('Student updated successfully')); exit; } $message=(mysqli_errno($conn)===1062)?'Student ID already exists. Please use a different Student ID.':mysqli_stmt_error($stmt); } }
}
?>
<?php include '../includes/page_start.php'; ?>
<div class="crud-toolbar"><div><h1 style="font-size:25px;margin:0 0 5px;">Edit Student</h1><p style="margin:0;color:var(--muted);font-size:13px;">Update the selected student's information.</p></div><a href="list.php" class="crud-btn crud-btn-secondary">← Back to Students</a></div>
<div class="crud-card"><div class="crud-card-header"><h3>Student Information</h3></div><div class="crud-card-body">
<?php if($message!==''): ?><div class="crud-alert crud-alert-danger"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" autocomplete="off"><input type="hidden" name="id" value="<?= $id ?>"><div class="crud-form-grid">
<div class="crud-field"><label>Student ID *</label><input type="text" name="student_id" value="<?= htmlspecialchars($_POST['student_id'] ?? $student['student_id']) ?>" required></div>
<div class="crud-field"><label>Full Name *</label><input type="text" name="fullname" value="<?= htmlspecialchars($_POST['fullname'] ?? $student['fullname']) ?>" required></div>
<?php $g=$_POST['gender'] ?? ($student['gender'] ?? ''); $d=$_POST['dob'] ?? ($student['dob'] ?? ''); $cid_cur = $_POST['class_id'] ?? ($student['class_id'] ?? ''); ?>
<div class="crud-field"><label>Class</label><select name="class_id"><option value="">-- Select Class --</option><?php foreach($classes_list as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ((string)$c['id'] === (string)$cid_cur) ? 'selected' : '' ?>><?= htmlspecialchars($c['class_name'].' '.$c['section']) ?></option><?php endforeach; ?></select></div>
<div class="crud-field"><label>Gender</label><select name="gender"><option value="">Select Gender</option><option value="Male" <?= $g==='Male'?'selected':'' ?>>Male</option><option value="Female" <?= $g==='Female'?'selected':'' ?>>Female</option><option value="Other" <?= $g==='Other'?'selected':'' ?>>Other</option></select></div>
<div class="crud-field"><label>Date of Birth</label><input type="date" name="dob" value="<?= htmlspecialchars($d) ?>"></div>
<div class="crud-field"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? ($student['email'] ?? '')) ?>"></div>
<div class="crud-field"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? ($student['phone'] ?? '')) ?>"></div>
<div class="crud-field full"><label>Address</label><textarea name="address"><?= htmlspecialchars($_POST['address'] ?? ($student['address'] ?? '')) ?></textarea></div>
</div><div class="crud-actions"><button type="submit" class="crud-btn crud-btn-primary">Update Student</button><a href="list.php" class="crud-btn crud-btn-secondary">Cancel</a></div></form>
</div></div>
<?php include '../includes/footer.php'; ?>
