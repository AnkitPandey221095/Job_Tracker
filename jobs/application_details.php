<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

if (!isset($_GET["id"])) {

    header("Location: view_applications.php");
    exit();

}

$id = (int) $_GET["id"];

$sql = "SELECT *
        FROM job_applications
        WHERE id = :id
        AND user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([

    ":id" => $id,

    ":user_id" => $_SESSION["user_id"]

]);

$application = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$application) {

    echo "<div class='container mt-5'>";

    echo "<div class='alert alert-danger'>";

    echo "Application not found.";

    echo "</div>";

    echo "</div>";

    require_once "../includes/footer.php";

    exit();

}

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

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>

Application Details

</h3>

</div>

<div class="card-body">

<h4>

<?= htmlspecialchars($application["company_name"]); ?>

</h4>

<p class="text-muted">

<?= htmlspecialchars($application["job_title"]); ?>

</p>

<hr>

<table class="table table-bordered">

<tr>

<th width="30%">Company</th>

<td><?= htmlspecialchars($application["company_name"]); ?></td>

</tr>

<tr>

<th>Job Title</th>

<td><?= htmlspecialchars($application["job_title"]); ?></td>

</tr>

<tr>

<th>Status</th>

<td>

<?= getStatusBadge($application["status"]); ?>

</td>

</tr>

<tr>

<th>Salary</th>

<td><?= htmlspecialchars($application["salary"]); ?></td>

</tr>

<tr>

<th>Location</th>

<td><?= htmlspecialchars($application["location"]); ?></td>

</tr>

<tr>

<th>Work Mode</th>

<td><?= htmlspecialchars($application["work_mode"]); ?></td>

</tr>

<tr>

<th>Employment Type</th>

<td><?= htmlspecialchars($application["employment_type"]); ?></td>

</tr>

<tr>

<th>Date Applied</th>

<td>

<?= date("d M Y", strtotime($application["date_applied"])); ?>

</td>

</tr>

<tr>

<th>Deadline</th>

<td>

<?= !empty($application["deadline"])
    ? date("d M Y", strtotime($application["deadline"]))
    : "-"; ?>

</td>

</tr>

<tr>

<th>Recruiter</th>

<td><?= htmlspecialchars($application["recruiter_name"]); ?></td>

</tr>

<tr>

<th>Email</th>

<td><?= htmlspecialchars($application["recruiter_email"]); ?></td>

</tr>

<tr>

<th>Notes</th>

<td><?= nl2br(htmlspecialchars($application["notes"])); ?></td>

</tr>

</table>

<?php if(!empty($application["resume_path"])): ?>

<a

href="../<?= $application["resume_path"]; ?>"

target="_blank"

class="btn btn-success">

View Resume

</a>

<?php endif; ?>

<hr>

<a

href="edit_application.php?id=<?= $application["id"]; ?>"

class="btn btn-warning">

Edit

</a>

<a

href="view_applications.php"

class="btn btn-secondary">

Back

</a>

</div>

</div>

</div>

<?php

require_once "../includes/footer.php";

?>