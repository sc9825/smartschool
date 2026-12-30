<?php
session_start();

$role = $_GET['role'] ?? '';

// Auto-detect role from referer URL if not explicitly supplied
if (!$role && isset($_SERVER['HTTP_REFERER'])) {
    if (strpos($_SERVER['HTTP_REFERER'], '/admin/') !== false) {
        $role = 'admin';
    } elseif (strpos($_SERVER['HTTP_REFERER'], '/teacher/') !== false) {
        $role = 'teacher';
    } elseif (strpos($_SERVER['HTTP_REFERER'], '/parent/') !== false) {
        $role = 'parent';
    }
}

if ($role === 'admin') {
    unset($_SESSION['admin_user_id'], $_SESSION['admin_login_id'], $_SESSION['admin_fullname']);
    if (($_SESSION['user_type'] ?? '') === 'admin') {
        unset($_SESSION['user_id'], $_SESSION['login_id'], $_SESSION['user_type'], $_SESSION['fullname']);
    }
} elseif ($role === 'teacher') {
    unset($_SESSION['teacher_user_id'], $_SESSION['teacher_login_id'], $_SESSION['teacher_fullname']);
    if (($_SESSION['user_type'] ?? '') === 'teacher') {
        unset($_SESSION['user_id'], $_SESSION['login_id'], $_SESSION['user_type'], $_SESSION['fullname']);
    }
} elseif ($role === 'parent') {
    unset($_SESSION['parent_user_id'], $_SESSION['parent_login_id'], $_SESSION['parent_fullname']);
    if (($_SESSION['user_type'] ?? '') === 'parent') {
        unset($_SESSION['user_id'], $_SESSION['login_id'], $_SESSION['user_type'], $_SESSION['fullname']);
    }
} else {
    // Destroy all sessions
    $_SESSION = [];
    session_destroy();
}

// If no role sessions remain active, destroy the session
if (empty($_SESSION['admin_user_id']) && empty($_SESSION['teacher_user_id']) && empty($_SESSION['parent_user_id'])) {
    $_SESSION = [];
    session_destroy();
}

header("Location: login.php");
exit;
?>
