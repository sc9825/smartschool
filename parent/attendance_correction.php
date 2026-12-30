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

$parent_id = (int)$_SESSION["user_id"];
$preselected_id = (int)($_GET["attendance_id"] ?? $_POST["attendance_id"] ?? 0);
$requested_status = trim($_POST["requested_status"] ?? "Present");
$reason = trim($_POST["reason"] ?? "");
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($preselected_id <= 0) {
        $error = "Please select a valid attendance record.";
    } elseif (!in_array($requested_status, ["Present", "Late", "Absent"], true)) {
        $error = "Please choose a valid requested status.";
    } elseif ($reason === "") {
        $error = "Please enter a reason for the attendance correction request.";
    } else {
        $check_stmt = mysqli_prepare(
            $conn,
            "SELECT a.id, a.status, a.attendance_date, s.fullname
             FROM attendance a
             INNER JOIN students s ON a.student_id = s.id
             WHERE a.id = ? AND s.parent_id = ?"
        );
        mysqli_stmt_bind_param($check_stmt, "ii", $preselected_id, $parent_id);
        mysqli_stmt_execute($check_stmt);
        $check_res = mysqli_stmt_get_result($check_stmt);
        $att_row = mysqli_fetch_assoc($check_res);

        if (!$att_row) {
            $error = "Invalid attendance record selected.";
        } elseif ($att_row["status"] === $requested_status) {
            $error = "Requested status must be different from the current status (" . $att_row["status"] . ").";
        } else {
            $dup_stmt = mysqli_prepare(
                $conn,
                "SELECT id FROM attendance_correction WHERE attendance_id = ? AND status = 'Pending'"
            );
            mysqli_stmt_bind_param($dup_stmt, "i", $preselected_id);
            mysqli_stmt_execute($dup_stmt);
            $dup_res = mysqli_stmt_get_result($dup_stmt);

            if (mysqli_num_rows($dup_res) > 0) {
                $error = "A pending correction request already exists for this attendance record.";
            } else {
                $ins_stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO attendance_correction (attendance_id, requested_status, reason, status)
                     VALUES (?, ?, ?, 'Pending')"
                );
                mysqli_stmt_bind_param($ins_stmt, "iss", $preselected_id, $requested_status, $reason);

                if (mysqli_stmt_execute($ins_stmt)) {
                    $msg = "Correction request submitted for " . $att_row["fullname"] . " (" . $att_row["attendance_date"] . ").";
                    header("Location: attendance_correction.php?success=" . urlencode($msg));
                    exit;
                }
                $error = "Unable to submit request: " . mysqli_stmt_error($ins_stmt);
            }
        }
    }
}

/* Attendance records eligible for selection (Absent/Late prioritized, plus preselected if any) */
$att_stmt = mysqli_prepare(
    $conn,
    "SELECT a.id, a.attendance_date, a.status,
            s.student_id AS student_code, s.fullname AS student_name,
            c.class_name, c.section
     FROM attendance a
     INNER JOIN students s ON a.student_id = s.id
     LEFT JOIN classes c ON s.class_id = c.id
     WHERE s.parent_id = ?
     ORDER BY (a.id = ?) DESC, (a.status != 'Present') DESC, a.attendance_date DESC
     LIMIT 120"
);
mysqli_stmt_bind_param($att_stmt, "ii", $parent_id, $preselected_id);
mysqli_stmt_execute($att_stmt);
$att_options = mysqli_stmt_get_result($att_stmt);

/* Correction request history for this parent's children */
$req_stmt = mysqli_prepare(
    $conn,
    "SELECT ac.*,
            a.attendance_date,
            a.status AS current_status,
            s.student_id AS student_code,
            s.fullname AS student_name,
            c.class_name,
            c.section,
            t.fullname AS approved_by_name
     FROM attendance_correction ac
     INNER JOIN attendance a ON ac.attendance_id = a.id
     INNER JOIN students s ON a.student_id = s.id
     LEFT JOIN classes c ON s.class_id = c.id
     LEFT JOIN teacher t ON ac.approved_by = t.id
     WHERE s.parent_id = ?
     ORDER BY ac.created_at DESC, ac.id DESC"
);
mysqli_stmt_bind_param($req_stmt, "i", $parent_id);
mysqli_stmt_execute($req_stmt);
$requests_result = mysqli_stmt_get_result($req_stmt);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Correction Requests - Smart School</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-icon">S</div>
            <div class="logo-text">
                <h3>Smart School</h3>
                <span>Parent Portal</span>
            </div>
        </div>

        <div class="sidebar-section">Main Menu</div>
        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php">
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
                <a href="attendance_correction.php" class="active">
                    <span class="menu-icon">↻</span>
                    Correction Requests
                </a>
            </li>
        </ul>

        <div class="sidebar-section">Updates</div>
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
                    <a href="../auth/logout.php" class="logout-link">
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
                    <h2>Attendance Correction Requests</h2>
                    <p>Submit and track attendance correction requests for your children</p>
                </div>
            </div>

            <div class="topbar-user">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION["fullname"] ?? "P", 0, 1)); ?>
                </div>
                <div class="user-info">
                    <strong><?php echo htmlspecialchars($_SESSION["fullname"] ?? "Parent"); ?></strong>
                    <span>Parent</span>
                </div>
            </div>
        </header>

        <section class="dashboard-content">
            <div class="crud-toolbar">
                <div>
                    <h1 style="font-size: 24px; margin: 0 0 5px;">Attendance Correction</h1>
                    <p style="margin: 0; color: var(--muted); font-size: 13px;">Request a teacher to review and correct an attendance entry.</p>
                </div>
                <div>
                    <a href="attendance_history.php" class="crud-btn crud-btn-secondary">← Back to History</a>
                </div>
            </div>

            <?php if (isset($_GET["success"])): ?>
            <div class="crud-alert crud-alert-success">
                <?php echo htmlspecialchars($_GET["success"]); ?>
            </div>
            <?php endif; ?>

            <?php if ($error !== ""): ?>
            <div class="crud-alert crud-alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <!-- SUBMIT REQUEST FORM -->
            <div class="crud-card" style="margin-bottom: 24px;">
                <div class="crud-card-header">
                    <h3>Submit New Correction Request</h3>
                </div>
                <div class="crud-card-body">
                    <?php if (mysqli_num_rows($att_options) === 0): ?>
                        <p style="color: var(--muted); font-size: 13px;">No attendance records found for your children yet.</p>
                    <?php else: ?>
                    <form method="post">
                        <div class="crud-form-grid">
                            <div class="crud-field">
                                <label for="attendance_id">Child &amp; Attendance Date *</label>
                                <select name="attendance_id" id="attendance_id" required>
                                    <option value="">-- Select Attendance Record --</option>
                                    <?php while ($opt = mysqli_fetch_assoc($att_options)): ?>
                                        <?php
                                        $cls_label = trim(($opt["class_name"] ?? "") . " " . ($opt["section"] ?? ""));
                                        $label = $opt["attendance_date"] . " | " . $opt["student_name"] . " (" . $opt["student_code"] . ")";
                                        if ($cls_label !== "") {
                                            $label .= " - " . $cls_label;
                                        }
                                        $label .= " | Current: " . $opt["status"];
                                        ?>
                                        <option value="<?php echo (int)$opt["id"]; ?>" <?php echo ((int)$opt["id"] === $preselected_id) ? "selected" : ""; ?>>
                                            <?php echo htmlspecialchars($label); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="crud-field">
                                <label for="requested_status">Requested Status *</label>
                                <select name="requested_status" id="requested_status" required>
                                    <option value="Present" <?php echo $requested_status === "Present" ? "selected" : ""; ?>>Present</option>
                                    <option value="Late" <?php echo $requested_status === "Late" ? "selected" : ""; ?>>Late</option>
                                    <option value="Absent" <?php echo $requested_status === "Absent" ? "selected" : ""; ?>>Absent</option>
                                </select>
                            </div>

                            <div class="crud-field full">
                                <label for="reason">Reason for Correction *</label>
                                <textarea name="reason" id="reason" placeholder="Explain why the attendance should be corrected (e.g., medical visit, school activity, late bus, etc.)" required><?php echo htmlspecialchars($reason); ?></textarea>
                            </div>
                        </div>

                        <div class="crud-actions">
                            <button type="submit" class="crud-btn crud-btn-primary">Submit Correction Request</button>
                        </div>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- REQUESTS HISTORY TABLE -->
            <div class="crud-card">
                <div class="crud-card-header">
                    <h3>My Correction Requests</h3>
                    <span style="font-size: 12px; color: var(--muted);">Total: <?php echo mysqli_num_rows($requests_result); ?></span>
                </div>
                <div class="crud-card-body crud-table-wrap">
                    <table class="crud-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Class</th>
                                <th>Date</th>
                                <th>Original Status</th>
                                <th>Requested</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Reviewed By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($requests_result) > 0): ?>
                                <?php while ($r = mysqli_fetch_assoc($requests_result)): ?>
                                <?php $cls = trim(($r["class_name"] ?? "") . " " . ($r["section"] ?? "")); ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($r["student_name"]); ?></strong><br>
                                        <small style="color: var(--muted);"><?php echo htmlspecialchars($r["student_code"]); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($cls !== "" ? $cls : "—"); ?></td>
                                    <td><?php echo htmlspecialchars($r["attendance_date"]); ?></td>
                                    <td>
                                        <span class="badge <?php echo $r["current_status"] === "Present" ? "badge-success" : ($r["current_status"] === "Absent" ? "badge-danger" : "badge-warning"); ?>">
                                            <?php echo htmlspecialchars($r["current_status"]); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $r["requested_status"] === "Present" ? "badge-success" : ($r["requested_status"] === "Absent" ? "badge-danger" : "badge-warning"); ?>">
                                            <?php echo htmlspecialchars($r["requested_status"]); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($r["reason"]); ?></td>
                                    <td>
                                        <?php if ($r["status"] === "Approved"): ?>
                                            <span class="badge badge-success">Approved</span>
                                        <?php elseif ($r["status"] === "Rejected"): ?>
                                            <span class="badge badge-danger">Rejected</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($r["approved_by_name"] ?: "—"); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; color: var(--muted); padding: 25px;">
                                        No attendance correction requests submitted yet.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
