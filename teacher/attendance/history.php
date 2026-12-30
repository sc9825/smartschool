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
$class_id = (int)($_GET["class_id"] ?? 0);
$date = trim($_GET["date"] ?? "");
if ($date !== "" && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    $date = "";
}

$classes_res = mysqli_query(
    $conn,
    "SELECT id, class_name, section, class_teacher
     FROM classes
     ORDER BY CAST(REPLACE(class_name, 'Class ', '') AS UNSIGNED), class_name, section"
);
$classes_list = $classes_res ? mysqli_fetch_all($classes_res, MYSQLI_ASSOC) : [];

$where = [];
$types = "";
$params = [];

if ($class_id > 0) {
    $where[] = "students.class_id = ?";
    $types .= "i";
    $params[] = $class_id;
}
if ($date !== "") {
    $where[] = "attendance.attendance_date = ?";
    $types .= "s";
    $params[] = $date;
}

$where_sql = !empty($where) ? ("WHERE " . implode(" AND ", $where)) : "";
$limit_sql = ($class_id === 0 && $date === "") ? "LIMIT 300" : "LIMIT 1000";

$sql = "SELECT
            attendance.*,
            students.student_id,
            students.fullname,
            classes.class_name,
            classes.section
        FROM attendance
        INNER JOIN students ON attendance.student_id = students.id
        LEFT JOIN classes ON students.class_id = classes.id
        $where_sql
        ORDER BY attendance.attendance_date DESC, classes.id ASC, students.fullname ASC
        $limit_sql";

$stmt = mysqli_prepare($conn, $sql);
if ($types !== "") {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance History - Smart School</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <style>
        .filter-form-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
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
                <a href="mark.php">
                    <span class="menu-icon">✓</span>
                    Mark Attendance
                </a>
            </li>
            <li>
                <a href="history.php" class="active">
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
                    <h2>Attendance History</h2>
                    <p>View past student attendance records</p>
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
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Attendance History</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Filter student attendance records by class and date.</p>
                </div>
                <div>
                    <a href="mark.php<?php echo $class_id > 0 ? '?class_id=' . $class_id : ''; ?>" class="crud-btn crud-btn-primary">+ Mark Attendance</a>
                </div>
            </div>

            <?php if (isset($_GET["success"])): ?>
            <div class="crud-alert crud-alert-success">
                <?php echo htmlspecialchars($_GET["success"]); ?>
            </div>
            <?php endif; ?>

            <div class="crud-card">
                <div class="crud-card-header">
                    <h3>Attendance Records</h3>
                    <span style="font-size: 12px; color: var(--muted);">Showing: <?php echo mysqli_num_rows($result); ?></span>
                </div>
                <div class="crud-card-body">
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

                        <label for="date_filter">Date:</label>
                        <input type="date" name="date" id="date_filter" value="<?php echo htmlspecialchars($date); ?>">

                        <button type="submit" class="crud-btn crud-btn-primary">Filter</button>
                        <?php if ($class_id > 0 || $date !== ""): ?>
                            <a href="history.php" class="crud-btn crud-btn-secondary">Reset</a>
                        <?php endif; ?>
                    </form>

                    <div class="crud-table-wrap">
                        <table class="crud-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Class</th>
                                    <th>Status</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <?php $cls_text = trim(($row["class_name"] ?? "") . " " . ($row["section"] ?? "")); ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row["attendance_date"]); ?></td>
                                        <td><strong><?php echo htmlspecialchars($row["student_id"]); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row["fullname"]); ?></td>
                                        <td><?php echo htmlspecialchars($cls_text !== "" ? $cls_text : "—"); ?></td>
                                        <td>
                                            <?php if ($row["status"] == "Present"): ?>
                                                <span class="badge badge-success">Present</span>
                                            <?php elseif ($row["status"] == "Absent"): ?>
                                                <span class="badge badge-danger">Absent</span>
                                            <?php elseif ($row["status"] == "Late"): ?>
                                                <span class="badge badge-warning">Late</span>
                                            <?php else: ?>
                                                <span class="badge badge-info"><?php echo htmlspecialchars($row["status"]); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($row["remark"] ?: "—"); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; color: var(--muted); padding: 25px;">
                                            No attendance records found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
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
