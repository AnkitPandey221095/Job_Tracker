<?php

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($name) || empty($email) || empty($password)) {

    $error = "All fields are required.";

}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $error = "Please enter a valid email address.";

}
elseif (strlen($password) < 8) {

    $error = "Password must be at least 8 characters.";

}
else {

    // Check if email already exists
    $sql = "SELECT id FROM users WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(":email", $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {

        $error = "Email already exists.";

    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users(name, email, password)
        VALUES(:name, :email, :password)";

        $stmt = $conn->prepare($sql);

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashedPassword);

        if ($stmt->execute()) {

            $success = "Registration successful!";

        } else {

            $error = "Something went wrong.";

        }

    }

}

}

?>


<div class="auth-page">

    <div class="container">

        <div class="row justify-content-center align-items-center min-vh-100">

            <!-- Left Section -->

            <div class="col-lg-6 d-none d-lg-block">

                <div class="auth-left">

                    <span class="hero-badge">
                        🎯 Join JobTrack Pro
                    </span>

                    <h1>
                        Start Tracking Your Dream Career Today
                    </h1>

                    <p>
                        Create your free account and manage job applications,
                        interviews, offers, and career progress—all in one place.
                    </p>

                    <div class="auth-stats">

                        <div class="stat-item">

                            <h3>10K+</h3>

                            <span>Registered Users</span>

                        </div>

                        <div class="stat-item">

                            <h3>50K+</h3>

                            <span>Applications Managed</span>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Register Card -->

            <div class="col-lg-5 col-md-8">

                <div class="auth-card">

                    <div class="text-center mb-4">

                        <h2>Create Account</h2>

                        <p class="text-muted">
                            Join JobTrack Pro today
                        </p>

                    </div>

                    <?php if(!empty($error)): ?>

                        <div class="alert alert-danger">

                            <i class="bi bi-exclamation-circle-fill me-2"></i>

                            <?php echo $error; ?>

                        </div>

                    <?php endif; ?>

                    <?php if(!empty($success)): ?>

                        <div class="alert alert-success">

                            <i class="bi bi-check-circle-fill me-2"></i>

                            <?php echo $success; ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <!-- Name -->

                        <div class="mb-3">

                            <label class="form-label">

                                Full Name

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-person"></i>

                                </span>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your full name"
                                    required>

                            </div>

                        </div>

                        <!-- Email -->

                        <div class="mb-3">

                            <label class="form-label">

                                Email Address

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-envelope"></i>

                                </span>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    required>

                            </div>

                        </div>

                        <!-- Password -->

                        <div class="mb-3">

                            <label class="form-label">

                                Password

                            </label>

                            <div class="input-group">

                                <span class="input-group-text">

                                    <i class="bi bi-lock"></i>

                                </span>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Create a password"
                                    required>

                                <button
                                    class="btn btn-light border"
                                    type="button"
                                    onclick="togglePassword()">

                                    <i id="eyeIcon"
                                       class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100 auth-btn">

                            Create Account

                        </button>

                    </form>

                    <div class="text-center mt-4">

                        Already have an account?

                        <a href="login.php">

                            Login

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function togglePassword(){

    const password=document.getElementById("password");
    const eye=document.getElementById("eyeIcon");

    if(password.type==="password"){

        password.type="text";
        eye.classList.replace("bi-eye","bi-eye-slash");

    }else{

        password.type="password";
        eye.classList.replace("bi-eye-slash","bi-eye");

    }

}

</script>

<?php require_once "../includes/footer.php"; ?>