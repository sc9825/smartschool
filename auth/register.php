```php
<?php
session_start();

$error = $_GET["error"] ?? "";
$success = $_GET["success"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Smart School</title>

    <link rel="stylesheet"
          href="../assets/css/register.css">
</head>

<body>

<div class="register-container">

    <div class="register-card">

        <div class="register-header">

            <div class="logo">
                🎓
            </div>

            <h1>Create Account</h1>

            <p>Register for Smart School</p>

        </div>


        <?php if ($error != ""): ?>

            <div class="message error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <?php if ($success != ""): ?>

            <div class="message success">
                <?= htmlspecialchars($success) ?>
            </div>

        <?php endif; ?>


        <form action="register_process.php"
              method="POST"
              id="registerForm">


            <!-- ACCOUNT TYPE -->

            <div class="form-group">

                <label for="user_type">
                    Register As
                </label>

                <select
                    name="user_type"
                    id="user_type"
                    required>

                    <option value="">
                        Select Account Type
                    </option>

                    <option value="teacher">
                        Teacher
                    </option>

                    <option value="parent">
                        Parent
                    </option>

                </select>

            </div>


            <!-- USER ID -->

            <div class="form-group">

                <label for="user_id">
                    User ID
                </label>

                <input
                    type="text"
                    name="user_id"
                    id="user_id"
                    placeholder="Enter your ID"
                    required
                    autocomplete="username">

                <small id="idHelp">
                    Enter your Teacher ID or Parent ID
                </small>

            </div>


            <!-- FULL NAME -->

            <div class="form-group">

                <label for="fullname">
                    Full Name
                </label>

                <input
                    type="text"
                    name="fullname"
                    id="fullname"
                    placeholder="Enter your full name"
                    required>

            </div>


            <!-- EMAIL -->

            <div class="form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="Enter your email"
                    required>

            </div>


            <!-- PHONE -->

            <div class="form-group">

                <label for="phone">
                    Phone Number
                </label>

                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    placeholder="Enter phone number">

            </div>


            <!-- PASSWORD -->

            <div class="form-group">

                <label for="password">
                    Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Create password"
                        required
                        minlength="6">

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword('password', this)">
                        Show
                    </button>

                </div>

            </div>


            <!-- CONFIRM PASSWORD -->

            <div class="form-group">

                <label for="confirm_password">
                    Confirm Password
                </label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        name="confirm_password"
                        id="confirm_password"
                        placeholder="Confirm password"
                        required
                        minlength="6">

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword('confirm_password', this)">
                        Show
                    </button>

                </div>

                <small id="passwordMessage"></small>

            </div>


            <button
                type="submit"
                class="register-btn">

                Create Account

            </button>

        </form>


        <div class="login-link">

            Already have an account?

            <a href="login.php">
                Login
            </a>

        </div>

    </div>

</div>


<script>

function togglePassword(id, button) {

    const input =
        document.getElementById(id);

    if (input.type === "password") {

        input.type = "text";
        button.textContent = "Hide";

    } else {

        input.type = "password";
        button.textContent = "Show";

    }
}


/* PASSWORD MATCH */

const password =
    document.getElementById("password");

const confirmPassword =
    document.getElementById("confirm_password");

const message =
    document.getElementById("passwordMessage");


function checkPassword() {

    if (confirmPassword.value === "") {

        message.textContent = "";
        return;
    }

    if (password.value !== confirmPassword.value) {

        message.textContent =
            "Passwords do not match";

        message.className = "password-error";

    } else {

        message.textContent =
            "Passwords match";

        message.className = "password-success";

    }
}


password.addEventListener(
    "input",
    checkPassword
);

confirmPassword.addEventListener(
    "input",
    checkPassword
);


/* ACCOUNT TYPE HELP */

document
    .getElementById("user_type")
    .addEventListener("change", function () {

        const help =
            document.getElementById("idHelp");

        if (this.value === "teacher") {

            help.textContent =
                "Enter your Teacher ID";

        } else if (this.value === "parent") {

            help.textContent =
                "Enter your Parent ID";

        } else {

            help.textContent =
                "Enter your Teacher ID or Parent ID";

        }

    });


/* FORM VALIDATION */

document
    .getElementById("registerForm")
    .addEventListener("submit", function (event) {

        if (
            password.value !==
            confirmPassword.value
        ) {

            event.preventDefault();

            alert(
                "Password and Confirm Password must match."
            );

            return;
        }

        if (password.value.length < 6) {

            event.preventDefault();

            alert(
                "Password must contain at least 6 characters."
            );

        }

    });

</script>

</body>
</html>
```
