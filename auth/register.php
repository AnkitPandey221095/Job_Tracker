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


<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">

                    <h3>Create Account</h3>

                </div>
                
                <div class="card-body">

                <?php if(!empty($error)): ?>

                    <div class="alert alert-danger">

                <?php echo $error; ?>

                    </div>

                <?php endif; ?>

                <?php if(!empty($success)): ?>

                    <div class="alert alert-success">

                <?php echo $success; ?>

                    </div>

                <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                required>

                        </div>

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

                            Register

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
require_once "../includes/footer.php";
?>