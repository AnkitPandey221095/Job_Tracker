<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand fw-bold"
           href="<?php echo BASE_URL; ?>">
            JobTrack Pro
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <?php if(isset($_SESSION["user_id"])): ?>

                    <li class="nav-item">
        <a class="nav-link" href="<?php echo BASE_URL; ?>dashboard/dashboard.php">
            Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo BASE_URL; ?>jobs/view_applications.php">
            Applications
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo BASE_URL; ?>jobs/create_application.php">
            Add Application
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo BASE_URL; ?>profile/profile.php">
            Profile
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link text-danger" href="<?php echo BASE_URL; ?>auth/logout.php">
            Logout
        </a>
    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>auth/login.php">
                        Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>auth/register.php">
                        Register
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>