<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>EcoShop</title>

    <!-- IMPORTANT: Correct CSS Path -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<header>
    <div class="logo">EcoShop</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart</a>

        <?php if(isset($_SESSION['user'])): ?>
            <span style="color:white; font-weight:bold;">
                Hi, <?= htmlspecialchars($_SESSION['user']) ?>!
            </span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>
