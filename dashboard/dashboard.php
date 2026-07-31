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



<div class="container my-5">

<h2 class="mb-4">

Welcome,

<?= htmlspecialchars($_SESSION["user_name"]); ?>

👋

</h2>

<div class="row">

<div class="col-md-4 mb-4">

<div class="card shadow border-0">

<div class="card-body">

<h6>Total Applications</h6>

<h2>

<?= $totalApplications ?>

</h2>

</div>

</div>

</div>

<!--  -->

<div class="col-md-4 mb-4">

<div class="card shadow border-0">

<div class="card-body">

<h6>Applied</h6>

<h2>

<?= $appliedCount ?>

</h2>

</div>

</div>

</div>


<!--  -->

<div class="col-md-4 mb-4">

<div class="card shadow border-0">

<div class="card-body">

<h6>Interview Phase</h6>

<h2>

<?= $interviewCount ?>

</h2>

</div>

</div>

</div>

<!--  -->

<div class="col-md-4 mb-4">

<div class="card shadow border-0">

<div class="card-body">

<h6>Total Offers</h6>

<h2>

<?= $offerCount ?>

</h2>

</div>

</div>

</div>

<!--  -->

<div class="col-md-4 mb-4">

<div class="card shadow border-0">

<div class="card-body">

<h6>Total Rejections</h6>

<h2>

<?= $rejectCount ?>

</h2>

</div>

</div>

</div>


<div class="card shadow">

<div class="card-header">

Recent Applications

</div>

<div class="card-body">

<table class="table">

<thead>

<tr>

<th>Company</th>

<th>Position</th>

<th>Status</th>

<th>Applied</th>

</tr>

</thead>

<tbody>

<?php foreach($recentApplications as $app): ?>

<tr>

<td><?= htmlspecialchars($app["company_name"]); ?></td>

<td><?= htmlspecialchars($app["job_title"]); ?></td>

<td><?= getStatusBadge($app["status"]); ?></td>

<td>

<?= date("d M Y",strtotime($app["date_applied"])); ?>

</td>

</tr>

<?php endforeach; ?>