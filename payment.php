<?php
session_start();
include 'includes/auth.php'; // ensures only logged-in users can access payment

if(isset($_POST['pay'])){
    $amount = $_POST['amount'];
    $method = $_POST['method'];
    $success = "Payment of $amount via $method was successful!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="form-container">
    <h2>Payment Page</h2>
    <?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
    <form method="POST">
        <input type="number" name="amount" placeholder="Amount" required><br><br>
        <select name="method" required>
            <option value="Credit Card">Credit Card</option>
            <option value="Paypal">Paypal</option>
            <option value="Cash on Delivery">Cash on Delivery</option>
        </select><br><br>
        <button type="submit" name="pay">Pay Now</button>
    </form>
</div>
</body>
</html>
