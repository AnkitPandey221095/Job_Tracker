<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {


$user_id = $_SESSION["user_id"];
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

$resume = $_FILES["resume"];

$resumeName = $resume["name"];
$resumeTmp = $resume["tmp_name"];
$resumeSize = $resume["size"];
$resumeError = $resume["error"];

$fileExtension = strtolower(pathinfo($resumeName, PATHINFO_EXTENSION));

$allowed = ["pdf"];

$resumePath = null;

// Handle Resume Upload
if ($resumeError === 0) {

    $fileExtension = strtolower(pathinfo($resumeName, PATHINFO_EXTENSION));

    $allowed = ["pdf"];

    if (!in_array($fileExtension, $allowed)) {

        $error = "Only PDF files are allowed.";

    } elseif ($resumeSize > 2 * 1024 * 1024) {

        $error = "File size must not exceed 2 MB.";

    } else {

        $newResumeName = uniqid("resume_", true) . ".pdf";

        $uploadDirectory = "../assets/uploads/resumes/";

        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0777, true);
        }

        $destination = $uploadDirectory . $newResumeName;

        if (move_uploaded_file($resumeTmp, $destination)) {

            // Save relative path in database
            $resumePath = "assets/uploads/resumes/" . $newResumeName;

        } else {

            $error = "Failed to upload resume.";

        }
    }
}

if (

    empty($company_name) ||

    empty($job_title) ||

    empty($work_mode) ||

    empty($employment_type) ||

    empty($date_applied) ||

    empty($status)

) {

    $error = "Please fill all required fields.";

}

if (empty($error)) {

    $sql = "INSERT INTO job_applications (

        user_id,
        company_name,
        job_title,
        job_description,
        job_link,
        resume_path,
        salary,
        location,
        work_mode,
        employment_type,
        date_applied,
        deadline,
        status,
        recruiter_name,
        recruiter_email,
        notes

    ) VALUES (

        :user_id,
        :company_name,
        :job_title,
        :job_description,
        :job_link,
        :resume_path,
        :salary,
        :location,
        :work_mode,
        :employment_type,
        :date_applied,
        :deadline,
        :status,
        :recruiter_name,
        :recruiter_email,
        :notes

    )";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":user_id", $user_id);
    $stmt->bindParam(":company_name", $company_name);
    $stmt->bindParam(":job_title", $job_title);
    $stmt->bindParam(":job_description", $job_description);
    $stmt->bindParam(":job_link", $job_link);
    $stmt->bindParam(":resume_path", $resumePath);
    $stmt->bindParam(":salary", $salary);
    $stmt->bindParam(":location", $location);
    $stmt->bindParam(":work_mode", $work_mode);
    $stmt->bindParam(":employment_type", $employment_type);
    $stmt->bindParam(":date_applied", $date_applied);

    if (empty($deadline)) {
        $deadline = null;
    }

    $stmt->bindParam(":deadline", $deadline);

    $stmt->bindParam(":status", $status);
    $stmt->bindParam(":recruiter_name", $recruiter_name);
    $stmt->bindParam(":recruiter_email", $recruiter_email);
    $stmt->bindParam(":notes", $notes);

    if ($stmt->execute()) {

        $_SESSION["success"] = "Application added successfully.";

        header("Location: view_applications.php");
        exit();

    } else {

        $error = "Something went wrong. Please try again.";

    }

}

}

?>

<div class="container my-5">

    <h2 class="mb-4">
        Create Job Application
    </h2>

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
                required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Job Link
            </label>

            <input
                type="url"
                name="job_link"
                class="form-control">

        </div>

        <div class="mb-3">

            <label class="form-label">
                Job Description
            </label>

            <textarea
                name="job_description"
                class="form-control"
                rows="4"></textarea>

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
                    class="form-control">

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Location
                </label>

                <input
                    type="text"
                    name="location"
                    class="form-control">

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

                    <option>
                        Remote
                    </option>

                    <option>
                        Hybrid
                    </option>

                    <option>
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

                    <option>
                        Full-time
                    </option>

                    <option>
                        Internship
                    </option>

                    <option>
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
                    required>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Deadline
                </label>

                <input
                    type="date"
                    name="deadline"
                    class="form-control">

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

            <option value="Applied">Applied</option>

            <option value="OA Scheduled">OA Scheduled</option>

            <option value="OA Completed">OA Completed</option>

            <option value="Shortlisted">Shortlisted</option>

            <option value="Technical Round 1">Technical Round 1</option>

            <option value="Technical Round 2">Technical Round 2</option>

            <option value="HR Round">HR Round</option>

            <option value="Offer Received">Offer Received</option>

            <option value="Rejected">Rejected</option>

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
                    class="form-control">

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Recruiter Email
                </label>

                <input
                    type="email"
                    name="recruiter_email"
                    class="form-control">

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
        class="btn btn-primary btn-lg">

        Save Application

    </button>

</div>

</form>
</div>

<?php
require_once "../includes/footer.php";
?>