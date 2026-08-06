<?php

session_start();

require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Data
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Validate Input
    if (empty($email) || empty($password)) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Check if user exists
        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $conn->prepare($sql);

        $stmt->bindParam(":email", $email);

        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // User not found
        if (!$user) {

            $error = "Invalid email or password.";

        }

        // Password incorrect
        elseif (!password_verify($password, $user["password"])) {

            $error = "Invalid email or password.";

        }

        // Login successful
        else {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["user_email"] = $user["email"];

            header("Location: ../dashboard/dashboard.php");
            exit();

        }

    }

}

?>



<div class="auth-page">

    <div class="container">

        <div class="row justify-content-center align-items-center min-vh-100">

            <!-- Left Side -->

            <div class="col-lg-6 d-none d-lg-block">

                <div class="auth-left">

                    <span class="hero-badge">
                        🚀 Welcome Back
                    </span>

                    <h1>
                        Continue Your Job Search Journey
                    </h1>

                    <p>

                        Track applications, interviews and offers
                        from one beautiful dashboard.

                    </p>

                    <div class="auth-stats">

                        <div class="stat-item">

                            <h3>500+</h3>

                            <span>Applications Tracked</span>

                        </div>

                        <div class="stat-item">

                            <h3>98%</h3>

                            <span>User Satisfaction</span>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Login Card -->

            <div class="col-lg-5 col-md-8">

                <div class="auth-card">

                    <div class="text-center mb-4">

                        <h2>Login</h2>

                        <p class="text-muted">

                            Sign in to continue

                        </p>

                    </div>

                    <?php if(!empty($error)): ?>

                        <div class="alert alert-danger">

                            <i class="bi bi-exclamation-circle-fill"></i>

                            <?php echo $error; ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST" novalidate>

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
                                    placeholder="Enter your password"
                                    required>

                                <button
                                    class="btn btn-light border"
                                    type="button"
                                    onclick="togglePassword()">

                                    <i id="eyeIcon" class="bi bi-eye"></i>

                                </button>

                            </div>

                        </div>

                        <div class="d-flex justify-content-between mb-4">

                            <div class="form-check">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="remember">

                                <label
                                    class="form-check-label"
                                    for="remember">

                                    Remember me

                                </label>

                            </div>

                            <a href="forgot_password.php">

                                Forgot Password?

                            </a>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100 auth-btn">

                            Login

                        </button>

                    </form>

                    <div class="text-center mt-4">

                        Don't have an account?

                        <a href="register.php">

                            Register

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