<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . '/../includes/header.php';
?>
<h2 style="text-align:center; margin-top:30px;">Admin Dashboard</h2>

<div class="admin-menu" style="text-align:center; margin-top:20px;">
    <a href="products.php" style="margin:10px;">Manage Products</a>
    <a href="orders.php" style="margin:10px;">Manage Orders</a>
    <a href="logout.php" style="margin:10px; color:red;">Logout</a>
</div>


<?php include __DIR__ . '/../includes/footer.php'; ?>
