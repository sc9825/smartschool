<?php

session_start(); if (isset($_SESSION['parent_user_id'])) { $_SESSION['user_id'] = $_SESSION['parent_user_id']; $_SESSION['login_id'] = $_SESSION['parent_login_id']; $_SESSION['user_type'] = 'parent'; $_SESSION['fullname'] = $_SESSION['parent_fullname']; } 

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_type"] != "parent"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";

$parent_id = $_SESSION["user_id"];


/* Children */

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        students.*,
        classes.class_name,
        classes.section
     FROM students
     LEFT JOIN classes
     ON students.class_id = classes.id
     WHERE students.parent_id=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $parent_id
);

mysqli_stmt_execute($stmt);

$children_result =
mysqli_stmt_get_result($stmt);

$total_children =
mysqli_num_rows($children_result);


/* Attendance */

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        COUNT(attendance.id) AS total_days,
        SUM(
            attendance.status='Present'
        ) AS present_days
     FROM students
     LEFT JOIN attendance
     ON students.id = attendance.student_id
     WHERE students.parent_id=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $parent_id
);

mysqli_stmt_execute($stmt);

$attendance_result =
mysqli_stmt_get_result($stmt);

$attendance =
mysqli_fetch_assoc(
    $attendance_result
);

$total_days =
intval($attendance["total_days"]);

$present_days =
intval($attendance["present_days"]);

$percentage =
$total_days > 0
    ? round(
        ($present_days /
        $total_days) * 100
      )
    : 0;


/* Notices */

$notices = mysqli_query(
    $conn,
    "SELECT *
     FROM notices
     ORDER BY created_at DESC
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

<title>Parent Dashboard</title>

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

<span>Parent Portal</span>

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

<a href="child_attendance.php">

<span class="menu-icon">📊</span>

Child Attendance

</a>

</li>


<li>

<a href="attendance_history.php">

<span class="menu-icon">📅</span>

Attendance History

</a>

</li>

<li>

<a href="attendance_correction.php">

<span class="menu-icon">↻</span>

Correction Requests

</a>

</li>


</ul>


<div class="sidebar-section">

Updates

</div>


<ul class="sidebar-menu">


<li>

<a href="notifications.php">

<span class="menu-icon">🔔</span>

Notifications

</a>

</li>


<li>

<a href="announcements.php">

<span class="menu-icon">📢</span>

Announcements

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

<h2>Parent Dashboard</h2>

<p>
Monitor your child's school activities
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

<span>Parent</span>

</div>

</div>


</header>



<section class="dashboard-content">


<div class="welcome-card">

<h1>

Welcome,
<?php

echo htmlspecialchars(
    $_SESSION["fullname"]
);

?> 👋

</h1>

<p>

Stay updated with your child's attendance and school announcements.

</p>

</div>



<!-- STATS -->

<div class="stats-grid">


<div class="stat-card">

<div class="stat-info">

<span>My Children</span>

<h3>
<?php echo $total_children; ?>
</h3>

<small>
Registered children
</small>

</div>

<div class="stat-icon icon-purple">
🎓
</div>

</div>


<div class="stat-card">

<div class="stat-info">

<span>Attendance</span>

<h3>
<?php echo $percentage; ?>%
</h3>

<small>

<?php

if ($percentage < 75) {

echo "Needs attention";

} else {

echo "Good attendance";

}

?>

</small>

</div>


<div class="stat-icon
<?php
echo $percentage < 75
    ? "icon-red"
    : "icon-green";
?>">

<?php

echo $percentage < 75
    ? "!"
    : "✓";

?>

</div>

</div>


<div class="stat-card">

<div class="stat-info">

<span>Present Days</span>

<h3>
<?php echo $present_days; ?>
</h3>

<small>
Total present
</small>

</div>

<div class="stat-icon icon-blue">
✓
</div>

</div>


<div class="stat-card">

<div class="stat-info">

<span>Total Days</span>

<h3>
<?php echo $total_days; ?>
</h3>

<small>
Attendance records
</small>

</div>

<div class="stat-icon icon-orange">
📅
</div>

</div>


</div>



<!-- CONTENT -->

<div class="content-grid">


<!-- CHILDREN -->

<div class="dashboard-card">

<div class="card-header">

<h3>My Children</h3>

<a href="child_attendance.php">

View Attendance

</a>

</div>


<div class="card-body">

<table class="dashboard-table">

<thead>

<tr>

<th>Student</th>

<th>Class</th>

<th>Attendance</th>

</tr>

</thead>


<tbody>

<?php

mysqli_data_seek(
    $children_result,
    0
);

while (
    $child =
    mysqli_fetch_assoc(
        $children_result
    )
):


$child_id =
intval($child["id"]);


$child_att =
mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total,
        SUM(
            status='Present'
        ) AS present
     FROM attendance
     WHERE student_id=$child_id"
);


$att =
mysqli_fetch_assoc(
    $child_att
);


$child_total =
intval($att["total"]);

$child_present =
intval($att["present"]);


$child_percentage =
$child_total > 0
    ? round(
        ($child_present /
        $child_total) * 100
      )
    : 0;

?>

<tr>

<td>

<strong>

<?php

echo htmlspecialchars(
    $child["fullname"]
);

?>

</strong>

<br>

<small>

<?php

echo htmlspecialchars(
    $child["student_id"]
);

?>

</small>

</td>


<td>

<?php

echo htmlspecialchars(
    $child["class_name"]
    ?? "Not Assigned"
);

?>

<?php

if (!empty(
    $child["section"]
)):

?>

-

<?php

echo htmlspecialchars(
    $child["section"]
);

?>

<?php endif; ?>

</td>


<td>

<span class="badge
<?php

echo $child_percentage < 75
    ? "badge-danger"
    : "badge-success";

?>">

<?php
echo $child_percentage;
?>%

</span>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>



<!-- NOTICES -->

<div class="dashboard-card">

<div class="card-header">

<h3>Latest Notices</h3>

<a href="notifications.php">
View All
</a>

</div>


<div class="card-body">


<?php

while (
    $notice =
    mysqli_fetch_assoc($notices)
):

$date =
strtotime(
    $notice["notice_date"]
);

?>

<div class="notice-item">

<div class="notice-date">

<strong>

<?php
echo date("d", $date);
?>

</strong>

<span>

<?php
echo date("M", $date);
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

</h4>

<p>

<?php

echo htmlspecialchars(
    substr(
        $notice["description"],
        0,
        75
    )
);

?>

</p>

</div>

</div>

<?php endwhile; ?>


</div>

</div>


</div>



<!-- ATTENDANCE -->

<div
class="dashboard-card"
style="margin-top:20px;">

<div class="card-header">

<h3>
Overall Attendance
</h3>

<a href="attendance_history.php">
View History
</a>

</div>


<div class="card-body">


<div class="attendance-box">


<div
class="progress-circle"
style="
background:
conic-gradient(
<?php
echo $percentage < 75
    ? 'var(--danger)'
    : 'var(--success)';
?>
0deg
<?php
echo $percentage * 3.6;
?>deg,
#e5e7eb
<?php
echo $percentage * 3.6;
?>deg
360deg
);
">

<strong>

<?php echo $percentage; ?>%

</strong>

</div>


<div class="attendance-details">

<h4>

Child Attendance

</h4>

<p>

Your child's current attendance
percentage is
<strong>
<?php echo $percentage; ?>%
</strong>.

</p>


<?php if ($percentage < 75): ?>

<span class="badge badge-danger">

⚠ Low Attendance

</span>

<?php else: ?>

<span class="badge badge-success">

✓ Good Attendance

</span>

<?php endif; ?>


</div>


</div>


</div>

</div>



<!-- QUICK ACTIONS -->

<div
class="dashboard-card"
style="margin-top:20px;">

<div class="card-header">

<h3>
Quick Actions
</h3>

</div>


<div class="card-body">

<div class="quick-actions">


<a
href="child_attendance.php"
class="quick-action">

<div class="quick-action-icon">
📊
</div>

<strong>
Child Attendance
</strong>

<span>
Check current attendance
</span>

</a>


<a
href="attendance_history.php"
class="quick-action">

<div class="quick-action-icon">
📅
</div>

<strong>
Attendance History
</strong>

<span>
View daily records
</span>

</a>


<a
href="notifications.php"
class="quick-action">

<div class="quick-action-icon">
🔔
</div>

<strong>
Notifications
</strong>

<span>
Important school updates
</span>

</a>


<a
href="attendance_correction.php"
class="quick-action">

<div class="quick-action-icon">
↻
</div>

<strong>
Correction Request
</strong>

<span>
Request attendance fix
</span>

</a>


<a
href="announcements.php"
class="quick-action">

<div class="quick-action-icon">
📢
</div>

<strong>
Announcements
</strong>

<span>
School announcements
</span>

</a>


</div>

</div>

</div>



<div class="dashboard-footer">

Smart School Parent Portal ©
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