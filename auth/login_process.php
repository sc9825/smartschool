```php
<?php

session_start();

require_once "../config/database.php";

$user_type = $_POST["user_type"] ?? "";
$user_id   = trim($_POST["user_id"] ?? "");
$password  = $_POST["password"] ?? "";


/* Check empty fields */
if ($user_type == "" || $user_id == "" || $password == "") {
    header("Location: login.php?error=All fields are required");
    exit;
}


/* =====================================================
   ADMIN LOGIN
   ===================================================== */

if ($user_type == "admin") {

    $sql = "SELECT * FROM admin WHERE username = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Database error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        /*
         * Check password:
         * 1. bcrypt/password_hash()
         * 2. SHA1 (old project passwords)
         * 3. MD5 (if any old password exists)
         */

        $password_valid = false;

        // Bcrypt
        if (password_verify($password, $user["pass"])) {
            $password_valid = true;
        }

        // SHA1
        elseif (strtolower($user["pass"]) === strtolower(sha1($password))) {
            $password_valid = true;
        }

        if ($password_valid) {

            $_SESSION["admin_user_id"]  = $user["id"];
            $_SESSION["admin_login_id"] = $user["username"];
            $_SESSION["admin_fullname"] = $user["fullname"];

            $_SESSION["user_id"]  = $user["id"];
            $_SESSION["login_id"] = $user["username"];
            $_SESSION["user_type"] = "admin";
            $_SESSION["fullname"] = $user["fullname"];

            header("Location: ../admin/dashboard.php");
            exit;
        }
    }

    header("Location: login.php?error=Invalid admin ID or password");
    exit;
}


/* =====================================================
   TEACHER LOGIN
   ===================================================== */

elseif ($user_type == "teacher") {

    $sql = "SELECT * FROM teacher WHERE teacherid = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Database error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        /* Verify bcrypt OR SHA1 password */
        $password_valid = false;

        // Bcrypt password
        if (password_verify($password, $user["pass"])) {
            $password_valid = true;
        }

        // SHA1 password
        elseif (strtolower($user["pass"]) === strtolower(sha1($password))) {
            $password_valid = true;
        }

        if ($password_valid) {

            $_SESSION["teacher_user_id"]  = $user["id"];
            $_SESSION["teacher_login_id"] = $user["teacherid"];
            $_SESSION["teacher_fullname"] = $user["fullname"];

            $_SESSION["user_id"]  = $user["id"];
            $_SESSION["login_id"] = $user["teacherid"];
            $_SESSION["user_type"] = "teacher";
            $_SESSION["fullname"] = $user["fullname"];

            header("Location: ../teacher/dashboard.php");
            exit;
        }
    }

    header("Location: login.php?error=Invalid teacher ID or password");
    exit;
}


/* =====================================================
   PARENT LOGIN
   ===================================================== */

elseif ($user_type == "parent") {

    $sql = "SELECT * FROM parent WHERE parentid = ?";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Database error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        /* Verify bcrypt OR SHA1 password */
        $password_valid = false;

        // Bcrypt password
        if (password_verify($password, $user["pass"])) {
            $password_valid = true;
        }

        // SHA1 password
        elseif (strtolower($user["pass"]) === strtolower(sha1($password))) {
            $password_valid = true;
        }

        if ($password_valid) {

            $_SESSION["parent_user_id"]  = $user["id"];
            $_SESSION["parent_login_id"] = $user["parentid"];
            $_SESSION["parent_fullname"] = $user["fullname"];

            $_SESSION["user_id"]  = $user["id"];
            $_SESSION["login_id"] = $user["parentid"];
            $_SESSION["user_type"] = "parent";
            $_SESSION["fullname"] = $user["fullname"];

            header("Location: ../parent/dashboard.php");
            exit;
        }
    }

    header("Location: login.php?error=Invalid parent ID or password");
    exit;
}


/* =====================================================
   INVALID USER TYPE
   ===================================================== */

else {

    header("Location: login.php?error=Invalid user type");
    exit;
}

?>
```
