<?php

include "includes/header.php";
include "includes/navbar.php";

?>

<!-- HERO SECTION -->

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center">

            <!-- Left Content -->

            <div class="col-lg-6">

                <span class="hero-badge">
                    🚀 Smart Job Application Tracker
                </span>

                <h1 class="hero-title">

                    Track Every Job.

                    <span>Land Your Dream Career.</span>

                </h1>

                <p class="hero-text">

                    Organize your job applications, interviews,
                    offers, and follow-ups in one beautiful dashboard.
                    Stay focused and never miss an opportunity.

                </p>

                <div class="hero-buttons">

                    <a href="<?php echo BASE_URL; ?>auth/register.php"
                       class="btn btn-primary btn-lg rounded-pill px-4">

                        Get Started

                    </a>

                    <a href="#features"
                       class="btn btn-outline-dark btn-lg rounded-pill px-4 ms-2">

                        Learn More

                    </a>

                </div>

            </div>

            <!-- Right Content -->

            <div class="col-lg-6 mt-5 mt-lg-0">

                <div class="dashboard-preview">

                    <div class="preview-card">

                        <div class="preview-header">

                            <h5>Dashboard Overview</h5>

                            <span class="badge bg-success">
                                Live
                            </span>

                        </div>

                        <div class="stats">

                            <div class="stat-box">

                                <h3>25</h3>

                                <p>Applications</p>

                            </div>

                            <div class="stat-box">

                                <h3>8</h3>

                                <p>Interviews</p>

                            </div>

                            <div class="stat-box">

                                <h3>4</h3>

                                <p>Offers</p>

                            </div>

                        </div>

                        <div class="progress-card">

                            <p>Weekly Progress</p>

                            <div class="progress">

                                <div class="progress-bar"
                                    style="width:75%">
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- FEATURES -->

<section class="features-section" id="features">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Why Choose JobTrack Pro?
            </h2>

            <p class="text-muted">

                Everything you need to manage your job search efficiently.

            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-briefcase-fill"></i>

                    <h4>Track Applications</h4>

                    <p>

                        Save every application with company details,
                        deadlines and status.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-calendar-check-fill"></i>

                    <h4>Interview Planner</h4>

                    <p>

                        Stay updated with interview schedules
                        and follow-ups.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="feature-card">

                    <i class="bi bi-graph-up-arrow"></i>

                    <h4>Insights</h4>

                    <p>

                        Analyze your job search progress with
                        useful statistics.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<?php

include "includes/footer.php";

?>