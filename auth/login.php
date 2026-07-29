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



<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">

                    <h3>Login</h3>

                </div>

                <div class="card-body">

                    <?php if(!empty($error)): ?>

                        <div class="alert alert-danger">

                            <?php echo $error; ?>

                        </div>

                    <?php endif; ?>

                    <form action="" method="POST" novalidate>

                        <div class="mb-3">

                            <label class="form-label">

                                Email

                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">

                                Password

                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            Login

                        </button>

                    </form>

                    <div class="text-center mt-3">

                        <a href="forgot_password.php">

                            Forgot Password?

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php

require_once "../includes/footer.php";

?>