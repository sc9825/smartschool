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

$teacher_id = (int)$_SESSION["user_id"];
$date = $_GET["date"] ?? date("Y-m-d");
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    $date = date("Y-m-d");
}
$class_id = (int)($_GET["class_id"] ?? 0);

$classes_res = mysqli_query(
    $conn,
    "SELECT id, class_name, section, class_teacher
     FROM classes
     ORDER BY CAST(REPLACE(class_name, 'Class ', '') AS UNSIGNED), class_name, section"
);
$classes_list = $classes_res ? mysqli_fetch_all($classes_res, MYSQLI_ASSOC) : [];

if ($class_id > 0) {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT s.*, c.class_name, c.section,
                a.status AS existing_status, a.remark AS existing_remark
         FROM students s
         LEFT JOIN classes c ON s.class_id = c.id
         LEFT JOIN attendance a ON a.student_id = s.id AND a.attendance_date = ?
         WHERE s.class_id = ?
         ORDER BY s.fullname"
    );
    mysqli_stmt_bind_param($stmt, "si", $date, $class_id);
} else {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT s.*, c.class_name, c.section,
                a.status AS existing_status, a.remark AS existing_remark
         FROM students s
         LEFT JOIN classes c ON s.class_id = c.id
         LEFT JOIN attendance a ON a.student_id = s.id AND a.attendance_date = ?
         ORDER BY CAST(REPLACE(COALESCE(c.class_name, ''), 'Class ', '') AS UNSIGNED), c.class_name, c.section, s.fullname"
    );
    mysqli_stmt_bind_param($stmt, "s", $date);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance - Smart School</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <style>
        .filter-form-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding: 14px 16px;
            background: #fafbff;
            border: 1px solid var(--border);
            border-radius: 10px;
        }
        .filter-form-group label {
            font-size: 13px;
            font-weight: 600;
        }
        .filter-form-group input[type="date"],
        .filter-form-group select {
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            background: #fff;
            color: var(--text);
            outline: none;
        }
        .attendance-input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 13px;
            outline: none;
            background: #fff;
        }
    </style>
</head>
<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">S</div>
            <div class="logo-text">
                <h3>Smart School</h3>
                <span>Teacher Portal</span>
            </div>
        </div>

        <div class="sidebar-section">Main Menu</div>
        <ul class="sidebar-menu">
            <li>
                <a href="../dashboard.php">
                    <span class="menu-icon">⌂</span>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="../profile.php">
                    <span class="menu-icon">👤</span>
                    My Profile
                </a>
            </li>
            <li>
                <a href="mark.php" class="active">
                    <span class="menu-icon">✓</span>
                    Mark Attendance
                </a>
            </li>
            <li>
                <a href="history.php">
                    <span class="menu-icon">📊</span>
                    Attendance History
                </a>
            </li>
            <li>
                <a href="../correction/list.php">
                    <span class="menu-icon">↻</span>
                    Corrections
                </a>
            </li>
        </ul>

        <div class="sidebar-section">Communication</div>
        <ul class="sidebar-menu">
            <li>
                <a href="../announcements/add.php">
                    <span class="menu-icon">📢</span>
                    Create Announcement
                </a>
            </li>
            <li>
                <a href="../announcements/list.php">
                    <span class="menu-icon">🗒️</span>
                    Announcements
                </a>
            </li>
            <li>
                <a href="../notices/list.php">
                    <span class="menu-icon">🔔</span>
                    Notices
                </a>
            </li>
        </ul>

        <div class="sidebar-bottom">
            <ul class="sidebar-menu">
                <li>
                    <a href="../../auth/logout.php" class="logout-link">
                        <span class="menu-icon">↪</span>
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-menu" onclick="toggleSidebar()">☰</button>
                <div class="page-title">
                    <h2>Mark Attendance</h2>
                    <p>Record daily student attendance</p>
                </div>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION["fullname"] ?? "T", 0, 1)); ?>
                </div>
                <div class="user-info">
                    <strong><?php echo htmlspecialchars($_SESSION["fullname"] ?? "Teacher"); ?></strong>
                    <span>Teacher</span>
                </div>
            </div>
        </header>

        <section class="dashboard-content">
            <div class="crud-toolbar">
                <div>
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Mark Attendance</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Filter by class, select date, and record student attendance status.</p>
                </div>
                <div>
                    <a href="history.php<?php echo $class_id > 0 ? '?class_id=' . $class_id : ''; ?>" class="crud-btn crud-btn-secondary">View Attendance History</a>
                </div>
            </div>

            <div class="crud-card">
                <div class="crud-card-header">
                    <h3>Attendance Sheet</h3>
                    <span style="font-size: 12px; color: var(--muted);">Students shown: <?php echo mysqli_num_rows($result); ?></span>
                </div>
                <div class="crud-card-body">
                    <!-- FILTER FORM -->
                    <form method="GET" class="filter-form-group">
                        <label for="class_filter">Filter by Class:</label>
                        <select name="class_id" id="class_filter" onchange="this.form.submit()">
                            <option value="0">All Classes</option>
                            <?php foreach ($classes_list as $cls): ?>
                                <?php
                                $label = trim($cls["class_name"] . " " . $cls["section"]);
                                if ((int)($cls["class_teacher"] ?? 0) === $teacher_id) {
                                    $label .= " (My Class)";
                                }
                                ?>
                                <option value="<?php echo (int)$cls["id"]; ?>" <?php echo ((int)$cls["id"] === $class_id) ? "selected" : ""; ?>>
                                    <?php echo htmlspecialchars($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <label for="attendance_date_filter">Date:</label>
                        <input
                            type="date"
                            id="attendance_date_filter"
                            name="date"
                            value="<?php echo htmlspecialchars($date); ?>"
                            onchange="this.form.submit()"
                            required>

                        <button type="submit" class="crud-btn crud-btn-primary">Apply Filter</button>
                        <?php if ($class_id > 0): ?>
                            <a href="mark.php?date=<?php echo urlencode($date); ?>" class="crud-btn crud-btn-secondary">All Classes</a>
                        <?php endif; ?>
                    </form>

                    <!-- ATTENDANCE SAVE FORM -->
                    <form action="save.php" method="POST">
                        <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($date); ?>">
                        <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">

                        <div class="crud-table-wrap">
                            <table class="crud-table">
                                <thead>
                                    <tr>
                                        <th style="width: 15%;">Student ID</th>
                                        <th style="width: 25%;">Full Name</th>
                                        <th style="width: 15%;">Class</th>
                                        <th style="width: 18%;">Status</th>
                                        <th style="width: 27%;">Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result) > 0): ?>
                                        <?php while ($student = mysqli_fetch_assoc($result)): ?>
                                        <?php
                                        $cls_text = trim(($student["class_name"] ?? "") . " " . ($student["section"] ?? ""));
                                        $cur_status = $student["existing_status"] ?? "Present";
                                        $cur_remark = $student["existing_remark"] ?? "";
                                        ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($student["student_id"]); ?></strong>
                                                <input
                                                    type="hidden"
                                                    name="student_id[]"
                                                    value="<?php echo (int)$student["id"]; ?>">
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($student["fullname"]); ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($cls_text !== "" ? $cls_text : "—"); ?>
                                            </td>
                                            <td>
                                                <select name="status[]" class="attendance-input">
                                                    <option value="Present" <?php echo $cur_status === "Present" ? "selected" : ""; ?>>Present</option>
                                                    <option value="Absent" <?php echo $cur_status === "Absent" ? "selected" : ""; ?>>Absent</option>
                                                    <option value="Late" <?php echo $cur_status === "Late" ? "selected" : ""; ?>>Late</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input
                                                    type="text"
                                                    name="remark[]"
                                                    class="attendance-input"
                                                    value="<?php echo htmlspecialchars($cur_remark); ?>"
                                                    placeholder="Optional remark">
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" style="text-align: center; color: var(--muted); padding: 25px;">
                                                No students found for the selected class.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if (mysqli_num_rows($result) > 0): ?>
                        <div class="crud-actions" style="margin-top: 25px;">
                            <button type="submit" class="crud-btn crud-btn-primary" style="padding: 10px 22px; font-size: 14px;">
                                Save Attendance
                            </button>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </section>
    </main>

</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("open");
}
</script>

</body>
</html>
