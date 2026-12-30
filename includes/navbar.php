<nav class="navbar navbar-dark bg-primary">

    <div class="container-fluid">

        <a class="navbar-brand"
           href="#">

            Smart School

        </a>

        <div>

            <span class="text-white me-3">

                Welcome,
                <?php
                echo htmlspecialchars(
                    $_SESSION["fullname"] ?? "User"
                );
                ?>

            </span>

            <a
            href="/smart-school-system/auth/logout.php"
            class="btn btn-light btn-sm">

                Logout

            </a>

        </div>

    </div>

</nav>