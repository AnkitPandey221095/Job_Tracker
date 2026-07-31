<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";

// Validate ID
if (!isset($_GET["id"])) {

    header("Location: view_applications.php");
    exit();

}

$id = (int) $_GET["id"];

// Fetch application (only if it belongs to logged-in user)
$sql = "SELECT resume_path
        FROM job_applications
        WHERE id = :id
        AND user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $id,
    ":user_id" => $_SESSION["user_id"]
]);

$application = $stmt->fetch(PDO::FETCH_ASSOC);

// If application doesn't exist
if (!$application) {

    $_SESSION["error"] = "Application not found.";

    header("Location: view_applications.php");
    exit();

}

// Delete Resume File
if (!empty($application["resume_path"])) {

    $filePath = "../" . $application["resume_path"];

    if (file_exists($filePath)) {

        unlink($filePath);

    }

}

// Delete Database Record
$sql = "DELETE FROM job_applications
        WHERE id = :id
        AND user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $id,
    ":user_id" => $_SESSION["user_id"]
]);

$_SESSION["success"] = "Application deleted successfully.";

header("Location: view_applications.php");
exit();

?>

<a href="delete_application.php?id=<?= $application["id"]; ?>"
   class="btn btn-sm btn-danger"
   onclick="return confirm('Are you sure you want to delete this application?');">

    Delete

</a>

<?php if(isset($_SESSION["error"])): ?>

<div class="alert alert-danger">

    <?= $_SESSION["error"]; ?>

</div>

<?php unset($_SESSION["error"]); ?>

<?php endif; ?>