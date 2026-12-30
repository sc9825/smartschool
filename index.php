<?php

session_start();

if (isset($_SESSION["user_id"])) {

    if ($_SESSION["user_type"] == "admin") {
        header("Location: admin/dashboard.php");
        exit;
    }

    elseif ($_SESSION["user_type"] == "teacher") {
        header("Location: teacher/dashboard.php");
        exit;
    }

    elseif ($_SESSION["user_type"] == "parent") {
        header("Location: parent/dashboard.php");
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Smart School Management System</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <link rel="stylesheet" href="assets/css/index.css">

</head>


<body>



<nav class="navbar navbar-expand-lg navbar-dark fixed-top">

    <div class="container">

        <a
            class="navbar-brand"
            href="index.php">

            <span class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </span>

            Smart School

        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div
            class="collapse navbar-collapse"
            id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a
                        class="nav-link active"
                        href="#home">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#features">
                        Features
                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="#about">
                        About
                    </a>
                </li>

                <li class="nav-item ms-lg-3">

                    <a
                        href="auth/login.php"
                        class="login-btn">

                        <i class="bi bi-box-arrow-in-right"></i>

                        Login

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>



<!-- =========================
     HERO SECTION
========================= -->

<section
    class="hero"
    id="home">

    <div class="hero-background"></div>

    <div class="container">

        <div class="row align-items-center min-vh-100">

            <!-- LEFT -->

            <div class="col-lg-7 hero-content">

                <div class="welcome-badge">

                    <i class="bi bi-stars"></i>

                    Welcome to Smart School

                </div>


                <h1>

                    Smarter Way to

                    <span>
                        Manage Your School
                    </span>

                </h1>


                <p class="hero-text">

                    A simple and powerful school management
                    system designed to connect students,
                    teachers, parents and administrators
                    in one place.

                </p>


                <div class="hero-buttons">

                    <a
                        href="auth/login.php"
                        class="primary-btn">

                        <i class="bi bi-box-arrow-in-right"></i>

                        Login to System

                    </a>


                    <a
                        href="#features"
                        class="secondary-btn">

                        Explore Features

                        <i class="bi bi-arrow-down"></i>

                    </a>

                </div>


                <!-- MINI STATS -->

                <div class="hero-stats">

                    <div class="stat">

                        <div class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div>
                            <strong>Students</strong>
                            <small>Management</small>
                        </div>

                    </div>


                    <div class="stat">

                        <div class="stat-icon">
                            <i class="bi bi-person-workspace"></i>
                        </div>

                        <div>
                            <strong>Teachers</strong>
                            <small>Management</small>
                        </div>

                    </div>


                    <div class="stat">

                        <div class="stat-icon">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>

                        <div>
                            <strong>Attendance</strong>
                            <small>Tracking</small>
                        </div>

                    </div>

                </div>

            </div>


            <!-- RIGHT -->

            <div class="col-lg-5">

                <div class="dashboard-card">

                    <div class="card-top">

                        <div>

                            <small>
                                SMART SCHOOL
                            </small>

                            <h4>
                                Management Dashboard
                            </h4>

                        </div>

                        <div class="dashboard-icon">

                            <i class="bi bi-mortarboard-fill"></i>

                        </div>

                    </div>


                    <div class="dashboard-line"></div>


                    <div class="dashboard-item">

                        <div class="item-icon students">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div class="item-text">

                            <strong>Students</strong>

                            <span>
                                Student information
                            </span>

                        </div>

                        <i class="bi bi-chevron-right"></i>

                    </div>


                    <div class="dashboard-item">

                        <div class="item-icon teachers">
                            <i class="bi bi-person-video3"></i>
                        </div>

                        <div class="item-text">

                            <strong>Teachers</strong>

                            <span>
                                Teacher management
                            </span>

                        </div>

                        <i class="bi bi-chevron-right"></i>

                    </div>


                    <div class="dashboard-item">

                        <div class="item-icon attendance">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <div class="item-text">

                            <strong>Attendance</strong>

                            <span>
                                Daily attendance
                            </span>

                        </div>

                        <i class="bi bi-chevron-right"></i>

                    </div>


                    <div class="dashboard-item">

                        <div class="item-icon notices">
                            <i class="bi bi-megaphone-fill"></i>
                        </div>

                        <div class="item-text">

                            <strong>Notices</strong>

                            <span>
                                School announcements
                            </span>

                        </div>

                        <i class="bi bi-chevron-right"></i>

                    </div>


                    <div class="secure-box">

                        <i class="bi bi-shield-check"></i>

                        <div>

                            <strong>
                                Secure Access
                            </strong>

                            <span>
                                Admin • Teacher • Parent
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================
     FEATURES
========================= -->

<section
    class="features-section"
    id="features">

    <div class="container">

        <div class="section-heading">

            <span>
                OUR FEATURES
            </span>

            <h2>
                Everything You Need
            </h2>

            <p>
                Manage your school's daily activities
                easily from one system.
            </p>

        </div>


        <div class="row g-4">


            <div class="col-md-6 col-lg-3">

                <div class="feature-card">

                    <div class="feature-icon blue">

                        <i class="bi bi-people-fill"></i>

                    </div>

                    <h4>
                        Student Management
                    </h4>

                    <p>
                        Manage student information,
                        profiles and records easily.
                    </p>

                </div>

            </div>


            <div class="col-md-6 col-lg-3">

                <div class="feature-card">

                    <div class="feature-icon purple">

                        <i class="bi bi-person-video3"></i>

                    </div>

                    <h4>
                        Teacher Management
                    </h4>

                    <p>
                        Manage teacher profiles and
                        attendance activities.
                    </p>

                </div>

            </div>


            <div class="col-md-6 col-lg-3">

                <div class="feature-card">

                    <div class="feature-icon green">

                        <i class="bi bi-calendar-check-fill"></i>

                    </div>

                    <h4>
                        Attendance
                    </h4>

                    <p>
                        Track daily student attendance
                        quickly and efficiently.
                    </p>

                </div>

            </div>


            <div class="col-md-6 col-lg-3">

                <div class="feature-card">

                    <div class="feature-icon orange">

                        <i class="bi bi-megaphone-fill"></i>

                    </div>

                    <h4>
                        Notices
                    </h4>

                    <p>
                        Share important school
                        announcements and notices.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================
     ABOUT
========================= -->

<section
    class="about-section"
    id="about">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <div class="about-image">

                    <div class="about-circle">

                        <i class="bi bi-mortarboard-fill"></i>

                    </div>

                    <div class="floating-card card-one">

                        <i class="bi bi-check-circle-fill"></i>

                        Easy Management

                    </div>

                    <div class="floating-card card-two">

                        <i class="bi bi-shield-check"></i>

                        Secure System

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="about-content">

                    <span>
                        ABOUT SMART SCHOOL
                    </span>

                    <h2>
                        One Platform for
                        Your Entire School
                    </h2>

                    <p>
                        Smart School Management System
                        provides a centralized platform for
                        administrators, teachers and parents.
                    </p>

                    <p>
                        From managing students and teachers
                        to tracking attendance and sharing
                        notices, everything can be managed
                        from one convenient system.
                    </p>


                    <div class="check-list">

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            Easy to use
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            Role-based access
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            Centralized information
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            Secure authentication
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =========================
     CTA
========================= -->

<section class="cta-section">

    <div class="container">

        <div class="cta-box">

            <div>

                <h2>
                    Ready to Get Started?
                </h2>

                <p>
                    Access your Smart School account
                    and manage everything from one place.
                </p>

            </div>


            <a
                href="auth/login.php"
                class="cta-btn">

                Login to System

                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

    </div>

</section>



<!-- =========================
     FOOTER
========================= -->

<footer>

    <div class="container">

        <div class="footer-content">

            <div>

                <h5>

                    <i class="bi bi-mortarboard-fill"></i>

                    Smart School

                </h5>

                <p>
                    Smart management for modern schools.
                </p>

            </div>


            <div class="footer-right">

                <span>
                    © <?php echo date("Y"); ?>
                    Smart School
                </span>

                <span>
                    All Rights Reserved
                </span>

            </div>

        </div>

    </div>

</footer>


<!-- Bootstrap JS -->

<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>