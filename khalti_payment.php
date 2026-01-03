<?php
session_start();
include 'includes/header.php';

$order_id = $_GET['order_id'] ?? '';
?>

<div style="
    max-width:600px;
    margin:60px auto;
    padding:30px;
    border:1px solid #093d52ff;
    text-align:center;
    border-radius:8px;
">
    <h2 style="margin-bottom:20px;">Khalti Payment</h2>

    <p><strong>Order ID:</strong> #<?= $order_id ?></p>
    <p>Please click the button below to complete your payment.</p>

    <button 
        onclick="paymentSuccess()" 
        style="
            padding:18px 40px;
            font-size:18px;
            background:#5C2D91;
            color:#fff;
            border:none;
            border-radius:6px;
            cursor:pointer;
            margin-top:20px;
        ">
        Pay with Khalti
    </button>
</div>

<script>
function paymentSuccess(){
    alert("Payment Successful via Khalti!\nYour order is on the way 🚚");
    window.location.href = "index.php";
}
</script>

<?php include 'includes/footer.php'; ?>
