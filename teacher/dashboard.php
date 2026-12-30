<?php

session_start(); if (isset($_SESSION['teacher_user_id'])) { $_SESSION['user_id'] = $_SESSION['teacher_user_id']; $_SESSION['login_id'] = $_SESSION['teacher_login_id']; $_SESSION['user_type'] = 'teacher'; $_SESSION['fullname'] = $_SESSION['teacher_fullname']; } 

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_type"] != "teacher"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

$teacher_id = (int)$_SESSION["user_id"];

/* Assigned Classes */
$cls_stmt = mysqli_prepare(
    $conn,
    "SELECT id, class_name, section
     FROM classes
     WHERE class_teacher = ?
     ORDER BY CAST(REPLACE(class_name, 'Class ', '') AS UNSIGNED), class_name, section"
);
mysqli_stmt_bind_param($cls_stmt, "i", $teacher_id);
mysqli_stmt_execute($cls_stmt);
$cls_res = mysqli_stmt_get_result($cls_stmt);
$assigned_classes = [];
while ($crow = mysqli_fetch_assoc($cls_res)) {
    $assigned_classes[] = $crow;
}
$assigned_class_labels = array_map(
    fn($c) => trim($c["class_name"] . " " . $c["section"]),
    $assigned_classes
);


/* Total students */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM students"
);

$total_students =
mysqli_fetch_assoc($result)["total"];


/* Today's attendance */

$today = date("Y-m-d");

$result = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total,
        SUM(
            status='Present'
        ) AS present
     FROM attendance
     WHERE attendance_date='$today'"
);

$attendance =
mysqli_fetch_assoc($result);

$total_attendance =
intval($attendance["total"]);

$present =
intval($attendance["present"]);

$attendance_percentage =
$total_attendance > 0
    ? round(
        ($present /
        $total_attendance) * 100
      )
    : 0;


/* Notices */

$notices = mysqli_query(
    $conn,
    "SELECT *
     FROM notices
     ORDER BY notice_date DESC, created_at DESC
     LIMIT 4"
);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Teacher Dashboard</title>

<link
rel="stylesheet"
href="../assets/css/dashboard.css">

</head>

<body>


<div class="dashboard-wrapper">


<!-- SIDEBAR -->

<aside class="sidebar" id="sidebar">


<div class="sidebar-logo">

    <div class="logo-icon">
        S
    </div>

    <div class="logo-text">

        <h3>Smart School</h3>

        <span>Teacher Portal</span>

    </div>

</div>


<div class="sidebar-section">
Main Menu
</div>


<ul class="sidebar-menu">


<li>

<a
href="dashboard.php"
class="active">

<span class="menu-icon">⌂</span>

Dashboard

</a>

</li>


<li>

<a href="profile.php">

<span class="menu-icon">👤</span>

My Profile

</a>

</li>


<li>

<a href="attendance/mark.php">

<span class="menu-icon">✓</span>

Mark Attendance

</a>

</li>


<li>

<a href="attendance/history.php">

<span class="menu-icon">📊</span>

Attendance History

</a>

</li>


<li>

<a href="correction/list.php">

<span class="menu-icon">↻</span>

Corrections

</a>

</li>


</ul>


<div class="sidebar-section">

Communication

</div>


<ul class="sidebar-menu">

<li>

<a href="announcements/add.php">

<span class="menu-icon">📢</span>

Create Announcement

</a>

</li>


<li>

<a href="announcements/list.php">

<span class="menu-icon">🗒️</span>

Announcements

</a>

</li>

<li>

<a href="notices/list.php">

<span class="menu-icon">🔔</span>

Notices

</a>

</li>

</ul>


<div class="sidebar-bottom">

<ul class="sidebar-menu">

<li>

<a
href="../auth/logout.php"
class="logout-link">

<span class="menu-icon">↪</span>

Logout

</a>

</li>

</ul>

</div>


</aside>



<!-- MAIN -->

<main class="main-content">


<header class="topbar">

<div class="topbar-left">

<button
class="mobile-menu"
onclick="toggleSidebar()">

☰

</button>


<div class="page-title">

<h2>Teacher Dashboard</h2>

<p>
Manage your classes and attendance
</p>

</div>

</div>


<div class="topbar-user">

<div class="user-avatar">

<?php

echo strtoupper(
    substr(
        $_SESSION["fullname"],
        0,
        1
    )
);

?>

</div>


<div class="user-info">

<strong>

<?php

echo htmlspecialchars(
    $_SESSION["fullname"]
);

?>

</strong>

<span>Teacher</span>

</div>

</div>

</header>



<section class="dashboard-content">


<div class="welcome-card">

<h1>

Good day,
<?php
echo htmlspecialchars(
    $_SESSION["fullname"]
);
?> 👋

</h1>

<p>

Keep your students engaged and attendance up to date.

</p>

</div>



<div class="stats-grid">


<div class="stat-card">

<div class="stat-info">

<span>Total Students</span>

<h3>
<?php echo $total_students; ?>
</h3>

<small>
Students in school
</small>

</div>

<div class="stat-icon icon-purple">
🎓
</div>

</div>


<div class="stat-card">

<div class="stat-info">

<span>Today's Attendance</span>

<h3>
<?php echo $attendance_percentage; ?>%
</h3>

<small>
<?php echo $present; ?> present
</small>

</div>

<div class="stat-icon icon-green">
✓
</div>

</div>


<div class="stat-card">

<div class="stat-info">

<span>Today's Date</span>

<h3>
<?php echo date("d"); ?>
</h3>

<small>
<?php echo date("F Y"); ?>
</small>

</div>

<div class="stat-icon icon-blue">
📅
</div>

</div>


<div class="stat-card">

<div class="stat-info">

<span>Assigned Class</span>

<h3 style="font-size:18px;">
<?php echo !empty($assigned_class_labels) ? htmlspecialchars(implode(", ", $assigned_class_labels)) : "Unassigned"; ?>
</h3>

<small>
<?php if (!empty($assigned_classes)): ?>
    <a href="attendance/mark.php?class_id=<?php echo (int)$assigned_classes[0]["id"]; ?>" style="color:var(--primary);text-decoration:none;">Mark class attendance →</a>
<?php else: ?>
    Academic staff
<?php endif; ?>
</small>

</div>

<div class="stat-icon icon-orange">
🏫
</div>

</div>


</div>



<div class="content-grid">


<!-- ATTENDANCE -->

<div class="dashboard-card">

<div class="card-header">

<h3>Today's Attendance</h3>

<a href="attendance/mark.php">
Mark Now
</a>

</div>


<div class="card-body">


<div class="attendance-box">


<div
class="progress-circle"
style="
background:
conic-gradient(
var(--success)
0deg
<?php
echo $attendance_percentage * 3.6;
?>deg,
#e5e7eb
<?php
echo $attendance_percentage * 3.6;
?>deg
360deg
);
">

<strong>

<?php
echo $attendance_percentage;
?>%

</strong>

</div>


<div class="attendance-details">

<h4>
Attendance Overview
</h4>

<p>

Students present today:
<strong>
<?php echo $present; ?>
</strong>

</p>

<a
href="attendance/history.php"
class="badge badge-info">

View History

</a>

</div>


</div>


</div>

</div>



<!-- NOTICES -->

<div class="dashboard-card">

<div class="card-header">

<h3>School Notices</h3>

<a href="notices/list.php">
View All
</a>

</div>


<div class="card-body">

<?php if ($notices && mysqli_num_rows($notices) > 0): ?>

<?php while (
    $notice =
    mysqli_fetch_assoc($notices)
): ?>

<div class="notice-item">

<div class="notice-date">

<strong>

<?php
echo date(
    "d",
    strtotime(
        $notice["notice_date"]
    )
);
?>

</strong>

<span>

<?php
echo date(
    "M",
    strtotime(
        $notice["notice_date"]
    )
);
?>

</span>

</div>


<div class="notice-content">

<h4>

<?php

echo htmlspecialchars(
    $notice["title"]
);

?>

<?php if (!empty($notice["notice_type"])): ?>
<span class="badge badge-info" style="margin-left:6px;"><?php echo htmlspecialchars($notice["notice_type"]); ?></span>
<?php endif; ?>

</h4>

<p>

<?php

echo htmlspecialchars(
    substr(
        $notice["description"],
        0,
        70
    )
);

?>

</p>

</div>

</div>

<?php endwhile; ?>

<?php else: ?>
<div style="text-align:center;color:var(--muted);padding:20px;font-size:13px;">
    No school notices found.
</div>
<?php endif; ?>

</div>

</div>


</div>



<!-- QUICK ACTIONS -->

<div
class="dashboard-card"
style="margin-top:20px;">

<div class="card-header">

<h3>Quick Actions</h3>

</div>


<div class="card-body">

<div class="quick-actions">


<a
href="attendance/mark.php"
class="quick-action">

<div class="quick-action-icon">
✓
</div>

<strong>
Mark Attendance
</strong>

<span>
Record today's attendance
</span>

</a>


<a
href="attendance/history.php"
class="quick-action">

<div class="quick-action-icon">
📊
</div>

<strong>
Attendance History
</strong>

<span>
View previous records
</span>

</a>


<a
href="announcements/add.php"
class="quick-action">

<div class="quick-action-icon">
+
</div>

<strong>
New Announcement
</strong>

<span>
Share information
</span>

</a>


<a
href="notices/list.php"
class="quick-action">

<div class="quick-action-icon">
🔔
</div>

<strong>
School Notices
</strong>

<span>
View school notices
</span>

</a>


<a
href="profile.php"
class="quick-action">

<div class="quick-action-icon">
👤
</div>

<strong>
My Profile
</strong>

<span>
View your information
</span>

</a>


</div>

</div>

</div>


<div class="dashboard-footer">

Smart School Teacher Portal ©
<?php echo date("Y"); ?>

</div>


</section>

</main>

</div>


<script>

function toggleSidebar() {

    document
    .getElementById("sidebar")
    .classList
    .toggle("open");

}

</script>


</body>

</html>