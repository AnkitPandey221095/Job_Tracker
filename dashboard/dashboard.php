<?php

require_once "../includes/auth_check.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

?>

<div class="container mt-5">

    <h1>Dashboard</h1>

    <h4>

        Welcome,

        <?php echo $_SESSION["user_name"]; ?>

        👋

    </h4>

</div>

<?php

require_once "../includes/footer.php";

?>