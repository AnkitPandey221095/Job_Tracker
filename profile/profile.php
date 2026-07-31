<?php

require_once "../includes/auth_check.php";
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

// Fetch logged-in user's details
$sql = "SELECT * FROM users WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":id" => $_SESSION["user_id"]
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: ../auth/logout.php");
    exit();
}

?>

<div class="container my-5">

    <h2 class="mb-4">My Profile</h2>

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">

            <h5 class="mb-0">👤 Profile Information</h5>

        </div>

        <div class="card-body">

            <table class="table table-bordered mb-0">

                <tr>
                    <th width="30%">Full Name</th>
                    <td><?= htmlspecialchars($user["name"]); ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($user["email"]); ?></td>
                </tr>

                <tr>
                    <th>Member Since</th>
                    <td><?= date("d M Y", strtotime($user["created_at"])); ?></td>
                </tr>

            </table>

        </div>

    </div>

    <!-- Security -->

    <div class="card shadow mb-4">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">🔐 Security</h5>

        </div>

        <div class="card-body">

            <a href="change_password.php"
               class="btn btn-warning">

                Change Password

            </a>

        </div>

    </div>

    <!-- Account -->

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h5 class="mb-0">⚙ Account</h5>

        </div>

        <div class="card-body">

            <a href="edit_profile.php"
               class="btn btn-primary">

                Edit Profile

            </a>

        </div>

    </div>

</div>

<?php

require_once "../includes/footer.php";

?>