<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Restores and verifies role session
 */
function restore_role_session($role) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_SESSION[$role . '_user_id'])) {
        $_SESSION['user_id']   = $_SESSION[$role . '_user_id'];
        $_SESSION['login_id']  = $_SESSION[$role . '_login_id'];
        $_SESSION['user_type'] = $role;
        $_SESSION['fullname']  = $_SESSION[$role . '_fullname'];
        return true;
    }

    if (isset($_SESSION['user_id']) && ($_SESSION['user_type'] ?? '') === $role) {
        $_SESSION[$role . '_user_id']  = $_SESSION['user_id'];
        $_SESSION[$role . '_login_id'] = $_SESSION['login_id'] ?? '';
        $_SESSION[$role . '_fullname'] = $_SESSION['fullname'] ?? '';
        return true;
    }

    return false;
}
?>
