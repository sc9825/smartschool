<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pre-selected role from URL
$preselect_role = $_GET['role'] ?? '';

// Check which roles are currently active in this browser session
$has_admin   = !empty($_SESSION['admin_user_id']);
$has_teacher = !empty($_SESSION['teacher_user_id']);
$has_parent  = !empty($_SESSION['parent_user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Smart School - Login</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../assets/css/login.css">
    <style>
        .active-sessions {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: 13px;
        }
        .active-sessions h4 {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #166534;
        }
        .session-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .session-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            color: #fff;
            transition: transform 0.15s ease;
        }
        .session-pill:hover {
            transform: translateY(-1px);
            color: #fff;
        }
        .pill-admin { background: #6366f1; }
        .pill-teacher { background: #0284c7; }
        .pill-parent { background: #16a34a; }
    </style>
</head>
<script>
function togglePassword() {
    const password = document.getElementById("password");
    const button = document.querySelector(".show-password");
    if (password.type === "password") {
        password.type = "text";
        button.textContent = "Hide";
    } else {
        password.type = "password";
        button.textContent = "Show";
    }
}
</script>
<body>

<div class="login-container">

    <h1>Smart School</h1>

    <p>Login to your account</p>

    <?php if ($has_admin || $has_teacher || $has_parent): ?>
        <div class="active-sessions">
            <h4>Active Tabs in this Browser:</h4>
            <div class="session-pills">
                <?php if ($has_admin): ?>
                    <a href="../admin/dashboard.php" target="_blank" class="session-pill pill-admin">
                        &#9998; Admin Tab &rarr;
                    </a>
                <?php endif; ?>
                <?php if ($has_teacher): ?>
                    <a href="../teacher/dashboard.php" target="_blank" class="session-pill pill-teacher">
                        &#128104;&#8205;&#127979; Teacher Tab &rarr;
                    </a>
                <?php endif; ?>
                <?php if ($has_parent): ?>
                    <a href="../parent/dashboard.php" target="_blank" class="session-pill pill-parent">
                        &#128106; Parent Tab &rarr;
                    </a>
                <?php endif; ?>
            </div>
            <div style="font-size: 11px; color: #166534; margin-top: 6px;">
                You can run Admin, Teacher & Parent simultaneously in different tabs!
            </div>
        </div>
    <?php endif; ?>

    <?php
    if (isset($_GET['error'])) {
        echo '<div class="error">' .
             htmlspecialchars($_GET['error']) .
             '</div>';
    }
    ?>

    <form action="login_process.php" method="POST">

        <div class="form-group">
            <label for="user_type">Login As</label>

            <select name="user_type" id="user_type" required>

                <option value="">-- Select Role --</option>

                <option value="admin" <?= $preselect_role === 'admin' ? 'selected' : '' ?>>
                    Administrator
                </option>

                <option value="teacher" <?= $preselect_role === 'teacher' ? 'selected' : '' ?>>
                    Teacher
                </option>

                <option value="parent" <?= $preselect_role === 'parent' ? 'selected' : '' ?>>
                    Parent
                </option>

            </select>
        </div>

        <div class="form-group">

            <label for="user_id">
                ID
            </label>

            <input
                type="text"
                name="user_id"
                id="user_id"
                placeholder="Enter your ID"
                required
            >

        </div>

        <div class="form-group">

            <label for="password">
                Password
            </label>

            <div class="password-wrapper">

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password">

                <button
                    type="button"
                    class="show-password"
                    onclick="togglePassword()">
                    Show
                </button>

            </div>

        </div>

        <button
            type="submit"
            class="login-btn"
        >
            Login
        </button>

    </form>

    <div class="register">

        New user?

        <a href="register.php">
            Register
        </a>

    </div>

</div>

</body>
</html>
