

<div class="sidebar">

    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="<?php echo BASE_URL; ?>dashboard/dashboard.php">
            <i class="bi bi-briefcase-fill"></i>
            JobTrack <span>Pro</span>
        </a>
    </div>

    <div class="arrow">
        ->
    </div>

    <!-- Navigation -->
    <ul class="sidebar-menu">

        <li>
            <a href="<?php echo BASE_URL; ?>dashboard/dashboard.php">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="<?php echo BASE_URL; ?>jobs/view_applications.php">
                <i class="bi bi-file-earmark-text-fill"></i>
                <span>Applications</span>
            </a>
        </li>

        <li>
            <a href="<?php echo BASE_URL; ?>jobs/create_application.php">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Add Application</span>
            </a>
        </li>

        <li>
            <a href="<?php echo BASE_URL; ?>profile/profile.php">
                <i class="bi bi-person-fill"></i>
                <span>Profile</span>
            </a>
        </li>

        <li>
            <a href="#">
                <i class="bi bi-gear-fill"></i>
                <span>Settings</span>
            </a>
        </li>

    </ul>

    <!-- Bottom -->
    <div class="sidebar-bottom">

        <a href="<?php echo BASE_URL; ?>auth/logout.php" class="logout-btn">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>

</div>