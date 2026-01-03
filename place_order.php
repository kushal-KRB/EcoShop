<?php
session_start();
require 'includes/db.php';
include 'includes/header.php';
include 'includes/auth.php';

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "<h2 style='text-align:center; margin-top:30px;'>Your cart is empty.</h2>";
    include 'includes/footer.php';
    exit;
}

// POST data
$customer_name = trim($_POST['customer_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$total_amount = floatval($_POST['total_amount'] ?? 0);
$payment_method = $_POST['payment_method'] ?? '';

if (empty($customer_name) || empty($phone) || empty($address) || $total_amount <= 0 || empty($payment_method)) {
    echo "<h3 style='color:red; text-align:center;'>Please fill in all fields correctly!</h3>";
    include 'includes/footer.php';
    exit;
}

// Fetch cart items
$cart_items = [];
$ids = implode(",", array_keys($_SESSION['cart']));
$query = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
while ($row = mysqli_fetch_assoc($query)) {
    $id = $row['id'];
    $qty = $_SESSION['cart'][$id];
    $row['quantity'] = $qty;
    $row['total'] = $qty * $row['price'];
    $cart_items[] = $row;
}

// Insert order
$stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, phone, address, total, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
if(!$stmt){
    die("Prepare failed: " . $conn->error);
}
$status = "On the way"; // set order status
$stmt->bind_param("isssdss", $_SESSION['user_id'], $customer_name, $phone, $address, $total_amount, $payment_method, $status);

if ($stmt->execute()) {
    $order_id = $conn->insert_id;
    unset($_SESSION['cart']); // clear cart

    // Redirect to gateway simulation
    if($payment_method == "khalti"){
        echo "<script>
            alert('Redirecting to Khalti Payment...');
            window.location.href='khalti_payment.php?order_id=$order_id';
        </script>";
    } elseif($payment_method == "esewa"){
        echo "<script>
            alert('Redirecting to eSewa Payment...');
            window.location.href='esewa_payment.php?order_id=$order_id';
        </script>";
    }
} else {
    echo "<h3 style='color:red; text-align:center;'>Failed to place order: ".$stmt->error."</h3>";
}
$stmt->close();
include 'includes/footer.php';
