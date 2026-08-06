<nav class="navbar navbar-expand-lg custom-navbar sticky-top">

    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand logo" href="<?php echo BASE_URL; ?>">
            <i class="bi bi-briefcase-fill"></i>
            JobTrack <span>Pro</span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0 shadow-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <i class="bi bi-list fs-2"></i>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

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

                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-danger px-4 rounded-pill"
                           href="<?php echo BASE_URL; ?>auth/logout.php">
                            Logout
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>auth/login.php">
                            Login
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-primary px-4 rounded-pill"
                           href="<?php echo BASE_URL; ?>auth/register.php">
                            Register
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>