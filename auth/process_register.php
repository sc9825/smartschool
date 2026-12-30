```php
<?php

session_start();

require_once "../config/database.php";


/* ONLY POST */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Location: register.php");
    exit;

}


/* GET FORM DATA */

$user_type =
    trim($_POST["user_type"] ?? "");

$user_id =
    trim($_POST["user_id"] ?? "");

$fullname =
    trim($_POST["fullname"] ?? "");

$email =
    trim($_POST["email"] ?? "");

$phone =
    trim($_POST["phone"] ?? "");

$password =
    $_POST["password"] ?? "";

$confirm_password =
    $_POST["confirm_password"] ?? "";


/* REQUIRED FIELDS */

if (
    $user_type === "" ||
    $user_id === "" ||
    $fullname === "" ||
    $email === "" ||
    $password === "" ||
    $confirm_password === ""
) {

    header(
        "Location: register.php?error=All required fields must be filled"
    );

    exit;

}


/* ACCOUNT TYPE */

if (
    $user_type !== "teacher" &&
    $user_type !== "parent"
) {

    header(
        "Location: register.php?error=Invalid account type"
    );

    exit;

}


/* PASSWORD MATCH */

if ($password !== $confirm_password) {

    header(
        "Location: register.php?error=Passwords do not match"
    );

    exit;

}


/* PASSWORD LENGTH */

if (strlen($password) < 6) {

    header(
        "Location: register.php?error=Password must be at least 6 characters"
    );

    exit;

}


/* EMAIL VALIDATION */

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    header(
        "Location: register.php?error=Invalid email address"
    );

    exit;

}


/* HASH PASSWORD */

$password_hash =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );


/* =========================
   TEACHER REGISTRATION
========================= */

if ($user_type === "teacher") {


    /* CHECK DUPLICATE */

    $check = mysqli_prepare(
        $conn,
        "SELECT id
         FROM teacher
         WHERE teacherid = ?"
    );

    mysqli_stmt_bind_param(
        $check,
        "s",
        $user_id
    );

    mysqli_stmt_execute($check);

    $result =
        mysqli_stmt_get_result($check);


    if (mysqli_num_rows($result) > 0) {

        header(
            "Location: register.php?error=Teacher ID already exists"
        );

        exit;

    }


    /* INSERT */

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO teacher
        (
            teacherid,
            fullname,
            email,
            phone,
            pass
        )
        VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $user_id,
        $fullname,
        $email,
        $phone,
        $password_hash
    );


    if (!mysqli_stmt_execute($stmt)) {

        header(
            "Location: register.php?error=Teacher registration failed"
        );

        exit;

    }

}


/* =========================
   PARENT REGISTRATION
========================= */

if ($user_type === "parent") {


    /* CHECK DUPLICATE */

    $check = mysqli_prepare(
        $conn,
        "SELECT id
         FROM parent
         WHERE parentid = ?"
    );

    mysqli_stmt_bind_param(
        $check,
        "s",
        $user_id
    );

    mysqli_stmt_execute($check);

    $result =
        mysqli_stmt_get_result($check);


    if (mysqli_num_rows($result) > 0) {

        header(
            "Location: register.php?error=Parent ID already exists"
        );

        exit;

    }


    /* INSERT */

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO parent
        (
            parentid,
            fullname,
            email,
            phone,
            pass
        )
        VALUES (?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $user_id,
        $fullname,
        $email,
        $phone,
        $password_hash
    );


    if (!mysqli_stmt_execute($stmt)) {

        header(
            "Location: register.php?error=Parent registration failed"
        );

        exit;

    }

}


/* SUCCESS */

header(
    "Location: login.php?success=Registration successful. Please login."
);

exit;

?>
```
