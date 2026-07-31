<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$error = "";
$success = "";

// Check if ID exists
if (!isset($_GET["id"])) {
    header("Location: view_applications.php");
    exit();
}

$id = (int)$_GET["id"];

// Fetch application of logged-in user only
$sql = "SELECT * FROM job_applications
        WHERE id = :id
        AND user_id = :user_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $id,
    ":user_id" => $_SESSION["user_id"]
]);

$application = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$application) {
    header("Location: view_applications.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 // Get Form Data
    $company_name = trim($_POST["company_name"]);
    $job_title = trim($_POST["job_title"]);
    $job_description = trim($_POST["job_description"]);
    $job_link = trim($_POST["job_link"]);
    $salary = trim($_POST["salary"]);
    $location = trim($_POST["location"]);
    $work_mode = $_POST["work_mode"];
    $employment_type = $_POST["employment_type"];
    $date_applied = $_POST["date_applied"];
    $deadline = $_POST["deadline"];
    $status = $_POST["status"];
    $recruiter_name = trim($_POST["recruiter_name"]);
    $recruiter_email = trim($_POST["recruiter_email"]);
    $notes = trim($_POST["notes"]);

    // Validation
    if (
        empty($company_name) ||
        empty($job_title) ||
        empty($work_mode) ||
        empty($employment_type) ||
        empty($date_applied) ||
        empty($status)
    ) {

        $error = "Please fill all required fields.";

    } else {

        // Keep old resume by default
        $resumePath = $application["resume_path"];

        // Check if user uploaded a new resume
        if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] == 0) {

            $resume = $_FILES["resume"];

            $resumeName = $resume["name"];
            $resumeTmp = $resume["tmp_name"];
            $resumeSize = $resume["size"];

            $extension = strtolower(pathinfo($resumeName, PATHINFO_EXTENSION));

            if ($extension != "pdf") {

                $error = "Only PDF files are allowed.";

            } elseif ($resumeSize > 2 * 1024 * 1024) {

                $error = "Resume size must not exceed 2 MB.";

            } else {

                $newResumeName = uniqid("resume_", true) . ".pdf";

                $uploadDir = "../assets/uploads/resumes/";

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $destination = $uploadDir . $newResumeName;

                if (move_uploaded_file($resumeTmp, $destination)) {

                    // Delete old resume
                    if (
                        !empty($application["resume_path"]) &&
                        file_exists("../" . $application["resume_path"])
                    ) {

                        unlink("../" . $application["resume_path"]);

                    }

                    $resumePath = "assets/uploads/resumes/" . $newResumeName;

                } else {

                    $error = "Failed to upload resume.";

                }

            }

        }

        // Update Database
        if (empty($error)) {

            $sql = "UPDATE job_applications SET

                        company_name = :company_name,
                        job_title = :job_title,
                        job_description = :job_description,
                        job_link = :job_link,
                        resume_path = :resume_path,
                        salary = :salary,
                        location = :location,
                        work_mode = :work_mode,
                        employment_type = :employment_type,
                        date_applied = :date_applied,
                        deadline = :deadline,
                        status = :status,
                        recruiter_name = :recruiter_name,
                        recruiter_email = :recruiter_email,
                        notes = :notes

                    WHERE id = :id
                    AND user_id = :user_id";

            $stmt = $conn->prepare($sql);

            $stmt->execute([

                ":company_name" => $company_name,
                ":job_title" => $job_title,
                ":job_description" => $job_description,
                ":job_link" => $job_link,
                ":resume_path" => $resumePath,
                ":salary" => $salary,
                ":location" => $location,
                ":work_mode" => $work_mode,
                ":employment_type" => $employment_type,
                ":date_applied" => $date_applied,
                ":deadline" => empty($deadline) ? null : $deadline,
                ":status" => $status,
                ":recruiter_name" => $recruiter_name,
                ":recruiter_email" => $recruiter_email,
                ":notes" => $notes,
                ":id" => $id,
                ":user_id" => $_SESSION["user_id"]

            ]);

            $_SESSION["success"] = "Application updated successfully.";

            header("Location: view_applications.php");
            exit();

        }

    }
}

?>

<div class="container my-5">

    <h2 class="mb-4">Edit Application</h2>

    <?php if(!empty($error)): ?>

<div class="alert alert-danger">

    <?php echo $error; ?>

</div>

<?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="card mb-4">

    <div class="card-header">
        <h5 class="mb-0">Basic Information</h5>
    </div>

    <div class="card-body">

        <div class="mb-3">

            <label class="form-label">
                Company Name
            </label>

            <input
                type="text"
                name="company_name"
                class="form-control"
                value="<?= htmlspecialchars($application["company_name"]); ?>"
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Job Title
            </label>

            <input
                type="text"
                name="job_title"
                class="form-control"
                value="<?= htmlspecialchars($application["job_title"]); ?>"
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Job Link
            </label>

            <input
                type="url"
                name="job_link"
                class="form-control"
                value="<?= htmlspecialchars($application["job_link"]); ?>"
                >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Job Description
            </label>

            <textarea
                name="job_description"
                class="form-control"
                rows="4"
                <?= htmlspecialchars($application["job_description"]); ?>
                ></textarea>

        </div>

    </div>

</div>
<div class="card mb-4">

    <div class="card-header">
        <h5 class="mb-0">
            Application Details
        </h5>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Salary
                </label>

                <input
                    type="text"
                    name="salary"
                    class="form-control"
                    value="<?= htmlspecialchars($application["salary"]); ?>"
                    >

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Location
                </label>

                <input
                    type="text"
                    name="location"
                    class="form-control"
                    value="<?= htmlspecialchars($application["location"]); ?>"
                    >

            </div>

        </div>

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Work Mode
                </label>

                <select
                    name="work_mode"
                    class="form-select"
                    required>

                    <option value="">
                        Select
                    </option>

                    <option value="Remote"
                    <?= $application["work_mode"]=="Remote" ? "selected" : ""; ?>>
                        Remote
                    </option>

                    <option value="Hybrid"
                    <?= $application["work_mode"]=="Hybrid" ? "selected" : ""; ?>>

                        Hybrid

                    </option>

                    <option value="On-site"
                    <?= $application["work_mode"]=="On-site" ? "selected" : ""; ?>>

                    On-site

                    </option>

                </select>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Employment Type
                </label>

                <select
                    name="employment_type"
                    class="form-select"
                    required>

                    <option value="">
                        Select
                    </option>

                    <option value="Full-time"
                    <?= $application["employment_type"]=="Full-time" ? "selected" : ""; ?>>

                    Full-time

                    </option>

                    <option value="Internship"
                    <?= $application["employment_type"]=="Internship" ? "selected" : ""; ?>>

                    Internship

                    </option>

                    <option value="Contract"
                    <?= $application["employment_type"]=="Contract" ? "selected" : ""; ?>>

                    Contract
                    </option>

                </select>

            </div>

        </div>

    </div>

</div>
<div class="card mb-4">

    <div class="card-header">
        <h5 class="mb-0">
            Important Dates
        </h5>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6">

                <label class="form-label">
                    Date Applied
                </label>

                <input
                    type="date"
                    name="date_applied"
                    class="form-control"
                    value="<?= $application["date_applied"]; ?>"
                    required>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Deadline
                </label>

                <input
                    type="date"
                    name="deadline"
                    class="form-control"
                    value="<?= $application["deadline"]; ?>">

            </div>

        </div>

    </div>

</div>
<div class="card mb-4">

    <div class="card-header">
        <h5 class="mb-0">Application Status</h5>
    </div>

    <div class="card-body">

        <label class="form-label">
            Current Status
        </label>

        <select
            name="status"
            class="form-select"
            required>

            <option value="">Select Status</option>

            <option value="Applied"
                    <?= $application["status"]=="Applied" ? "selected" : ""; ?>> Applied </option>

             <option value="OA Scheduled"
        <?= ($application["status"] == "OA Scheduled") ? "selected" : ""; ?>>
        OA Scheduled
    </option>

    <option value="OA Completed"
        <?= ($application["status"] == "OA Completed") ? "selected" : ""; ?>>
        OA Completed
    </option>

    <option value="Shortlisted"
        <?= ($application["status"] == "Shortlisted") ? "selected" : ""; ?>>
        Shortlisted
    </option>

    <option value="Technical Round 1"
        <?= ($application["status"] == "Technical Round 1") ? "selected" : ""; ?>>
        Technical Round 1
    </option>

    <option value="Technical Round 2"
        <?= ($application["status"] == "Technical Round 2") ? "selected" : ""; ?>>
        Technical Round 2
    </option>

    <option value="HR Round"
        <?= ($application["status"] == "HR Round") ? "selected" : ""; ?>>
        HR Round
    </option>

    <option value="Offer Received"
        <?= ($application["status"] == "Offer Received") ? "selected" : ""; ?>>
        Offer Received
    </option>

    <option value="Rejected"
        <?= ($application["status"] == "Rejected") ? "selected" : ""; ?>>
        Rejected
    </option>

        </select>

    </div>

</div>
<div class="card mb-4">

    <div class="card-header">
        <h5 class="mb-0">
            Recruiter Information
        </h5>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Recruiter Name
                </label>

                <input
                    type="text"
                    name="recruiter_name"
                    class="form-control"
                    value="<?= htmlspecialchars($application["recruiter_name"]); ?>"
                    >

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Recruiter Email
                </label>

                <input
                    type="email"
                    name="recruiter_email"
                    class="form-control"
                    value="<?= htmlspecialchars($application["recruiter_email"]); ?>"
                    >

            </div>

        </div>

    </div>

</div>
<div class="card mb-4">

    <div class="card-header">
        <h5 class="mb-0">
            Resume
        </h5>
    </div>

    <div class="card-body">

    <?php if(!empty($application["resume_path"])): ?>

<div class="mb-3">

<label class="form-label">

Current Resume

</label>

<br>

<a
href="../<?= $application["resume_path"]; ?>"
target="_blank"
class="btn btn-success btn-sm">

View Resume

</a>

</div>

<?php endif; ?>

        <label class="form-label">
            Upload Resume (PDF)
        </label>

        <input
            type="file"
            name="resume"
            class="form-control"
            accept=".pdf">

        <small class="text-muted">
            Only PDF files are allowed.
        </small>

    </div>

</div>
<div class="text-end">

    <button
    type="submit"
    class="btn btn-warning btn-lg">

    Update Application

    </button>

</div>

</form>
</div>