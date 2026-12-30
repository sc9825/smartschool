<?php

session_start(); if (isset($_SESSION['teacher_user_id'])) { $_SESSION['user_id'] = $_SESSION['teacher_user_id']; $_SESSION['login_id'] = $_SESSION['teacher_login_id']; $_SESSION['user_type'] = 'teacher'; $_SESSION['fullname'] = $_SESSION['teacher_fullname']; } 

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_type"] != "teacher"
) {
    header("Location: ../../auth/login.php");
    exit;
}

require_once "../../config/database.php";

$date = $_POST["attendance_date"] ?? "";
$class_id = (int)($_POST["class_id"] ?? 0);

$student_ids = $_POST["student_id"] ?? [];
$statuses = $_POST["status"] ?? [];
$remarks = $_POST["remark"] ?? [];

$teacher_id = $_SESSION["user_id"];

for ($i = 0; $i < count($student_ids); $i++) {

    $student_id = intval($student_ids[$i]);

    $status = $statuses[$i] ?? "Absent";

    $remark = $remarks[$i] ?? "";

    $sql = "INSERT INTO attendance
            (student_id, attendance_date, status, remark, marked_by)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            status=?,
            remark=?,
            marked_by=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isssissi",
        $student_id,
        $date,
        $status,
        $remark,
        $teacher_id,
        $status,
        $remark,
        $teacher_id
    );

    mysqli_stmt_execute($stmt);
}

$redirect = "history.php?success=" . urlencode("Attendance saved successfully");
if ($class_id > 0) {
    $redirect .= "&class_id=" . $class_id;
}
if ($date !== "") {
    $redirect .= "&date=" . urlencode($date);
}
header("Location: " . $redirect);

exit;

?>