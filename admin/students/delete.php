<?php
session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; } 
if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') { header('Location: ../../auth/login.php'); exit; }
require_once '../../config/database.php';
$id=(int)($_GET['id'] ?? $_POST['id'] ?? 0);
if($id<=0){ header('Location: list.php?error='.urlencode('Invalid student ID')); exit; }
$stmt=mysqli_prepare($conn,'DELETE FROM students WHERE id=?');
mysqli_stmt_bind_param($stmt,'i',$id);
if(mysqli_stmt_execute($stmt)){
    if(mysqli_stmt_affected_rows($stmt)>0) header('Location: list.php?success='.urlencode('Student deleted successfully'));
    else header('Location: list.php?error='.urlencode('Student not found'));
} else header('Location: list.php?error='.urlencode('Unable to delete student: '.mysqli_stmt_error($stmt)));
exit;
