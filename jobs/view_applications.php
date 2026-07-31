<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

/*
|--------------------------------------------------------------------------
| Status Badge Helper
|--------------------------------------------------------------------------
*/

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

/*
|--------------------------------------------------------------------------
| Pagination
|--------------------------------------------------------------------------
*/

// Current Page
$page = isset($_GET["page"]) ? (int) $_GET["page"] : 1;

if ($page < 1) {
    $page = 1;
}

// Records Per Page
$recordsPerPage = 10;

// Offset
$offset = ($page - 1) * $recordsPerPage;

/*
|--------------------------------------------------------------------------
| Count Total Records
|--------------------------------------------------------------------------
*/

$countQuery = $conn->prepare("
    SELECT COUNT(*)
    FROM job_applications
    WHERE user_id = :user_id
");

$countQuery->bindValue(
    ":user_id",
    $_SESSION["user_id"],
    PDO::PARAM_INT
);

$countQuery->execute();

$totalRecords = $countQuery->fetchColumn();

$totalPages = ceil($totalRecords / $recordsPerPage);

/*
|--------------------------------------------------------------------------
| Fetch Applications
|--------------------------------------------------------------------------
*/

$sql = "
SELECT *
FROM job_applications
WHERE user_id = :user_id
ORDER BY created_at DESC
LIMIT :limit OFFSET :offset
";

$stmt = $conn->prepare($sql);

$stmt->bindValue(
    ":user_id",
    $_SESSION["user_id"],
    PDO::PARAM_INT
);

$stmt->bindValue(
    ":limit",
    $recordsPerPage,
    PDO::PARAM_INT
);

$stmt->bindValue(
    ":offset",
    $offset,
    PDO::PARAM_INT
);

$stmt->execute();

$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>


<div class="container my-5">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>

        My Applications

    </h2>

    <a href="create_application.php"
       class="btn btn-primary">

        + Add Application

    </a>

</div>

<?php

if(isset($_SESSION["success"])){

?>

<div class="alert alert-success">

    <?= $_SESSION["success"]; ?>

</div>

<?php

unset($_SESSION["success"]);

}

?>

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>#</th>

<th>Company</th>

<th>Position</th>

<th>Status</th>

<th>Date Applied</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

if(count($applications)>0){

    $count=1;

    foreach($applications as $application){

?>

<tr>

<td><?= $count++; ?></td>

<td><?= htmlspecialchars($application["company_name"]); ?></td>

<td><?= htmlspecialchars($application["job_title"]); ?></td>

<td>

<?= getStatusBadge($application["status"]); ?>

</td>

<td>

<?= htmlspecialchars($application["date_applied"]); ?>

</td>

<td>

    <a href="application_details.php?id=<?= $application['id']; ?>"
       class="btn btn-sm btn-info">

        View

    </a>

    <a href="edit_application.php?id=<?= $application['id']; ?>"
       class="btn btn-sm btn-warning">

        Edit

    </a>

    <a href="delete_application.php?id=<?= $application['id']; ?>"
       class="btn btn-sm btn-danger"
       onclick="return confirm('Are you sure you want to delete this application?');">

        Delete

    </a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="6"
class="text-center">

No Applications Found

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

<?php if ($totalPages > 1): ?>

<nav class="mt-4">

    <ul class="pagination justify-content-center">

        <!-- Previous -->

        <?php if ($page > 1): ?>

            <li class="page-item">

                <a class="page-link"
                   href="?page=<?= $page - 1; ?>">

                    Previous

                </a>

            </li>

        <?php endif; ?>

        <!-- Page Numbers -->

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">

                <a class="page-link"
                   href="?page=<?= $i; ?>">

                    <?= $i; ?>

                </a>

            </li>

        <?php endfor; ?>

        <!-- Next -->

        <?php if ($page < $totalPages): ?>

            <li class="page-item">

                <a class="page-link"
                   href="?page=<?= $page + 1; ?>">

                    Next

                </a>

            </li>

        <?php endif; ?>

    </ul>

</nav>

<?php endif; ?>

<?php

require_once "../includes/footer.php";

?>

