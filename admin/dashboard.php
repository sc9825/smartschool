<?php

session_start(); if (isset($_SESSION['admin_user_id'])) { $_SESSION['user_id'] = $_SESSION['admin_user_id']; $_SESSION['login_id'] = $_SESSION['admin_login_id']; $_SESSION['user_type'] = 'admin'; $_SESSION['fullname'] = $_SESSION['admin_fullname']; } 

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_type"] != "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

require_once "../config/database.php";


/* ==============================
   STATISTICS
================================ */

function getTotal($conn, $table)
{
    $result = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM $table"
    );

    $row = mysqli_fetch_assoc($result);

    return $row["total"];
}


$total_students = getTotal($conn, "students");
$total_teachers = getTotal($conn, "teacher");
$total_parents = getTotal($conn, "parent");
$total_classes = getTotal($conn, "classes");


/* ==============================
   RECENT STUDENTS
================================ */

$recent_students = mysqli_query(
    $conn,
    "SELECT *
     FROM students
     ORDER BY id DESC
     LIMIT 5"
);


/* ==============================
   RECENT NOTICES
================================ */

$notices = mysqli_query(
    $conn,
    "SELECT *
     FROM notices
     ORDER BY created_at DESC
     LIMIT 4"
);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | Smart School</title>

<link
rel="stylesheet"
href="../assets/css/dashboard.css">

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>


<div class="dashboard-wrapper">


<!-- =====================================================
     SIDEBAR
====================================================== -->

<aside class="sidebar" id="sidebar">


    <div class="sidebar-logo">

        <div class="logo-icon">
            S
        </div>

        <div class="logo-text">

            <h3>Smart School</h3>

            <span>Management System</span>

        </div>

    </div>


    <div class="sidebar-section">
        Main Menu
    </div>


    <ul class="sidebar-menu">

        <li>

            <a href="dashboard.php"
               class="active">

                <span class="menu-icon">⌂</span>

                Dashboard

            </a>

        </li>


        <li>

            <a href="students/list.php">

                <span class="menu-icon">🎓</span>

                Students

            </a>

        </li>


        <li>

            <a href="teachers/list.php">

                <span class="menu-icon">👨‍🏫</span>

                Teachers

            </a>

        </li>


        <li>

            <a href="parents/list.php">

                <span class="menu-icon">👨‍👩‍👧</span>

                Parents

            </a>

        </li>


        <li>

            <a href="classes/list.php">

                <span class="menu-icon">🏫</span>

                Classes

            </a>

        </li>


        <li>

            <a href="subjects/list.php">

                <span class="menu-icon">📚</span>

                Subjects

            </a>

        </li>

    </ul>


    <div class="sidebar-section">

        Communication

    </div>


    <ul class="sidebar-menu">

        <li>

            <a href="announcements/list.php">

                <span class="menu-icon">📢</span>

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


    <div class="sidebar-section">

        Reports

    </div>


    <ul class="sidebar-menu">

        <li>

            <a href="reports/student_report.php">

                <span class="menu-icon">📊</span>

                Student Report

            </a>

        </li>


        <li>

            <a href="reports/attendance_report.php">

                <span class="menu-icon">📈</span>

                Attendance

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



<!-- =====================================================
     MAIN CONTENT
====================================================== -->

<main class="main-content">


<!-- TOPBAR -->

<header class="topbar">


    <div class="topbar-left">

        <button
        class="mobile-menu"
        onclick="toggleSidebar()">

            ☰

        </button>


        <div class="page-title">

            <h2>Dashboard</h2>

            <p>
                Overview of your school
            </p>

        </div>

    </div>


    <div class="topbar-user">

        <div class="user-avatar">

            <?php
            echo strtoupper(
                substr(
                    $_SESSION["fullname"] ?? "A",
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
                    ?? "Administrator"
                );
                ?>

            </strong>

            <span>Administrator</span>

        </div>

    </div>


</header>



<!-- CONTENT -->

<section class="dashboard-content">


<!-- WELCOME -->

<div class="welcome-card">

    <h1>

        Welcome back,
        <?php
        echo htmlspecialchars(
            $_SESSION["fullname"]
            ?? "Administrator"
        );
        ?> 👋

    </h1>

    <p>

        Here's what's happening in your school today.

    </p>

</div>



<!-- STATISTICS -->

<div class="stats-grid">


    <div class="stat-card">

        <div class="stat-info">

            <span>Total Students</span>

            <h3>
                <?php echo $total_students; ?>
            </h3>

            <small>↑ Active students</small>

        </div>

        <div class="stat-icon icon-purple">
            🎓
        </div>

    </div>


    <div class="stat-card">

        <div class="stat-info">

            <span>Total Teachers</span>

            <h3>
                <?php echo $total_teachers; ?>
            </h3>

            <small>↑ Teaching staff</small>

        </div>

        <div class="stat-icon icon-blue">
            👨‍🏫
        </div>

    </div>


    <div class="stat-card">

        <div class="stat-info">

            <span>Total Parents</span>

            <h3>
                <?php echo $total_parents; ?>
            </h3>

            <small>↑ Registered parents</small>

        </div>

        <div class="stat-icon icon-green">
            👨‍👩‍👧
        </div>

    </div>


    <div class="stat-card">

        <div class="stat-info">

            <span>Total Classes</span>

            <h3>
                <?php echo $total_classes; ?>
            </h3>

            <small>Current classes</small>

        </div>

        <div class="stat-icon icon-orange">
            🏫
        </div>

    </div>


</div>



<!-- MAIN GRID -->

<div class="content-grid">


<!-- RECENT STUDENTS -->

<div class="dashboard-card">

    <div class="card-header">

        <h3>Recently Added Students</h3>

        <a href="students/list.php">
            View All
        </a>

    </div>


    <div class="card-body">

        <table class="dashboard-table">

            <thead>

                <tr>

                    <th>Student</th>

                    <th>ID</th>

                    <th>Gender</th>

                </tr>

            </thead>


            <tbody>

            <?php

            while (
                $student =
                mysqli_fetch_assoc(
                    $recent_students
                )
            ):

            ?>

                <tr>

                    <td>

                        <strong>

                            <?php
                            echo htmlspecialchars(
                                $student["fullname"]
                            );
                            ?>

                        </strong>

                    </td>


                    <td>

                        <?php
                        echo htmlspecialchars(
                            $student["student_id"]
                        );
                        ?>

                    </td>


                    <td>

                        <span class="badge badge-info">

                            <?php
                            echo htmlspecialchars(
                                $student["gender"]
                            );
                            ?>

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

        <a href="notices/list.php">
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
                            80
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
            href="students/add.php"
            class="quick-action">

                <div class="quick-action-icon">
                    +
                </div>

                <strong>Add Student</strong>

                <span>
                    Register a new student
                </span>

            </a>


            <a
            href="teachers/add.php"
            class="quick-action">

                <div class="quick-action-icon">
                    +
                </div>

                <strong>Add Teacher</strong>

                <span>
                    Add teaching staff
                </span>

            </a>


            <a
            href="parents/add.php"
            class="quick-action">

                <div class="quick-action-icon">
                    +
                </div>

                <strong>Add Parent</strong>

                <span>
                    Register parent
                </span>

            </a>


            <a
            href="notices/add.php"
            class="quick-action">

                <div class="quick-action-icon">
                    !
                </div>

                <strong>Create Notice</strong>

                <span>
                    Publish school notice
                </span>

            </a>


        </div>

    </div>

</div>



<div class="dashboard-footer">

    Smart School Management System ©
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