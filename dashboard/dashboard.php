<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";


$userId = $_SESSION["user_id"];

$totalQuery = $conn->prepare("
SELECT COUNT(*) 
FROM job_applications
WHERE user_id = :user_id
");

$totalQuery->execute([
    ":user_id" => $userId
]);

$totalApplications = $totalQuery->fetchColumn();

$appliedQuery = $conn->prepare("
SELECT COUNT(*)
FROM job_applications
WHERE user_id = :user_id
AND status='Applied'
");

$appliedQuery->execute([
    ":user_id"=>$userId
]);

$appliedCount = $appliedQuery->fetchColumn();

$interviewQuery = $conn->prepare("
SELECT COUNT(*)
FROM job_applications
WHERE user_id=:user_id
AND status IN (
'Technical Round 1',
'Technical Round 2',
'HR Round'
)
");

$interviewQuery->execute([
":user_id"=>$userId
]);

$interviewCount=$interviewQuery->fetchColumn();

$offerQuery = $conn->prepare("
SELECT COUNT(*)
FROM job_applications
WHERE user_id=:user_id
AND status='Offer Received'
");

$offerQuery->execute([
":user_id"=>$userId
]);

$offerCount=$offerQuery->fetchColumn();

$rejectQuery=$conn->prepare("
SELECT COUNT(*)
FROM job_applications
WHERE user_id=:user_id
AND status='Rejected'
");

$rejectQuery->execute([
":user_id"=>$userId
]);

$rejectCount=$rejectQuery->fetchColumn();


$sql = "
SELECT company_name,
job_title,
status,
date_applied
FROM job_applications

WHERE user_id=:user_id

ORDER BY date_applied DESC

LIMIT 5
";

$stmt=$conn->prepare($sql);

$stmt->execute([
":user_id"=>$userId
]);

$recentApplications=$stmt->fetchAll(PDO::FETCH_ASSOC);

function getStatusBadge($status)
{
    switch ($status) {

        case "Applied":
            return '<span class="badge bg-primary">Applied</span>';

        case "OA Scheduled":
            return '<span class="badge bg-info text-dark">OA Scheduled</span>';

        case "OA Completed":
            return '<span class="badge bg-secondary">OA Completed</span>';

        case "Shortlisted":
            return '<span class="badge bg-success">Shortlisted</span>';

        case "Technical Round 1":
            return '<span class="badge bg-warning text-dark">Technical Round 1</span>';

        case "Technical Round 2":
            return '<span class="badge bg-warning text-dark">Technical Round 2</span>';

        case "HR Round":
            return '<span class="badge bg-dark">HR Round</span>';

        case "Offer Received":
            return '<span class="badge bg-success">Offer Received</span>';

        case "Rejected":
            return '<span class="badge bg-danger">Rejected</span>';

        default:
            return '<span class="badge bg-secondary">Unknown</span>';
    }
}

?>



<div class="main-content">

    <!-- Dashboard Header -->

    <div class="dashboard-header">

        <div>

            <h2 class="dashboard-title">
                Welcome back,
                <span><?= htmlspecialchars($_SESSION["user_name"]); ?></span>
                👋
            </h2>

            <p class="dashboard-subtitle">
                Here's an overview of your job search progress.
            </p>

        </div>

        <a href="<?php echo BASE_URL; ?>jobs/create_application.php"
           class="btn btn-primary rounded-pill px-4 mb-2">

            <i class="bi bi-plus-circle-fill me-2"></i>

            Add Application

        </a>

    </div>

    <!-- Statistics -->

    <div class="row g-4 mb-5">

        <div class="col-lg-3 col-md-6">

            <div class="stats-card">

                <div class="stats-icon bg-primary-subtle">

                    <i class="bi bi-briefcase-fill text-primary"></i>

                </div>

                <div>

                    <h6>Total Applications</h6>

                    <h2><?= $totalApplications ?></h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="stats-card">

                <div class="stats-icon bg-success-subtle">

                    <i class="bi bi-send-fill text-success"></i>

                </div>

                <div>

                    <h6>Applied</h6>

                    <h2><?= $appliedCount ?></h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="stats-card">

                <div class="stats-icon bg-warning-subtle">

                    <i class="bi bi-calendar-check-fill text-warning"></i>

                </div>

                <div>

                    <h6>Interview</h6>

                    <h2><?= $interviewCount ?></h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="stats-card">

                <div class="stats-icon bg-info-subtle">

                    <i class="bi bi-award-fill text-info"></i>

                </div>

                <div>

                    <h6>Offers</h6>

                    <h2><?= $offerCount ?></h2>

                </div>

            </div>

        </div>

        <div class="col-lg-3 col-md-6">

            <div class="stats-card">

                <div class="stats-icon bg-danger-subtle">

                    <i class="bi bi-x-circle-fill text-danger"></i>

                </div>

                <div>

                    <h6>Rejected</h6>

                    <h2><?= $rejectCount ?></h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Recent Applications -->

    <div class="dashboard-table">

        <div class="table-header">

            <h4>Recent Applications</h4>

        </div>

        <div class="table-responsive">

            <table class="table align-middle mb-0">

                <thead>

                    <tr>

                        <th>Company</th>

                        <th>Position</th>

                        <th>Status</th>

                        <th>Applied Date</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach($recentApplications as $app): ?>

                        <tr>

                            <td>

                                <strong>

                                    <?= htmlspecialchars($app["company_name"]); ?>

                                </strong>

                            </td>

                            <td>

                                <?= htmlspecialchars($app["job_title"]); ?>

                            </td>

                            <td>

                                <?= getStatusBadge($app["status"]); ?>

                            </td>

                            <td>

                                <?= date("d M Y",strtotime($app["date_applied"])); ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
require_once "../includes/footer.php";
?>