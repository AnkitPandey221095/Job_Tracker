<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/config.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?php echo SITE_NAME; ?></title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Custom CSS -->
    <link
        rel="stylesheet"
        href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/navbar.css">
<link rel="stylesheet"
href="<?php echo BASE_URL; ?>assets/css/home.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/footer.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/auth.css">
<!-- <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/sidebar.css"> -->
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/dashboard.css">


</head>

<body>