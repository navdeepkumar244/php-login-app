<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PHP User Management</title>

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<nav class="navbar">

    <h2>PHP User App</h2>

    <div>

        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="index.php">Dashboard</a>
            <a href="logout.php">Logout</a>

        <?php else: ?>

            <a href="login.php">Login</a>
            <a href="register.php">Register</a>

        <?php endif; ?>

    </div>

</nav>