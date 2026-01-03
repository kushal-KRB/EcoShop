<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';
include 'includes/auth.php';

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "<h2 style='text-align:center; margin-top:30px;'>Your cart is empty.</h2>";
    include 'includes/footer.php';
    exit;
}

// Fetch cart items
$cart_items = [];
$total = 0;
$ids = implode(",", array_keys($_SESSION['cart']));
$query = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids)");
while ($row = mysqli_fetch_assoc($query)) {
    $id = $row['id'];
    $qty = $_SESSION['cart'][$id];
    $row['quantity'] = $qty;
    $row['total'] = $qty * $row['price'];
    $total += $row['total'];

    // Ensure image path exists
    $row['image_path'] = (!empty($row['image']) && file_exists($row['image']))
        ? $row['image']
        : "assets/images/no-image.png";

    $cart_items[] = $row;
}
?>

<div class="container" style="max-width:700px; margin:50px auto;">
    <h2>Checkout</h2>

    <h3>Cart Summary</h3>
    <?php foreach($cart_items as $item): ?>
        <div style="display:flex; margin-bottom:10px; border-bottom:1px solid #ddd; padding-bottom:5px;">
            <img src="<?= $item['image_path'] ?>" width="80" alt="<?= $item['name'] ?>">
            <div style="margin-left:10px;">
                <strong><?= $item['name'] ?></strong><br>
                Qty: <?= $item['quantity'] ?><br>
                Price: $<?= number_format($item['price'],2) ?><br>
                Total: $<?= number_format($item['total'],2) ?>
            </div>
        </div>
    <?php endforeach; ?>

    <h3>Total: $<?= number_format($total,2) ?></h3>
    <hr>

    <form method="POST" action="place_order.php">
        <label>Full Name</label>
        <input type="text" name="customer_name" required style="width:100%; padding:8px; margin-bottom:10px;">
        
        <label>Phone</label>
        <input type="text" name="phone" required style="width:100%; padding:8px; margin-bottom:10px;">
        
        <label>Address</label>
        <textarea name="address" required style="width:100%; padding:8px; margin-bottom:10px;"></textarea>
        
        <input type="hidden" name="total_amount" value="<?= $total ?>">

        <h3>Select Payment Method</h3>

        <div class="payment-container" style="display:flex; gap:10px; margin-bottom:15px;">
            <div class="payment-btn khalti" data-method="khalti">
                Khalti
            </div>

            <div class="payment-btn esewa" data-method="esewa">
                eSewa
            </div>
        </div>

        <input type="hidden" name="payment_method" id="payment_method" required>

        <button type="submit" style="width:100%; padding:12px; background:#28a745; color:#fff; border:none; font-size:16px;">Pay & Place Order</button>
    </form>
</div>

<script>
// Set payment method on button click
document.querySelectorAll('.payment-btn').forEach(btn => {
    btn.addEventListener('click', function(){
        document.getElementById('payment_method').value = this.dataset.method;

        // Highlight selected
        document.querySelectorAll('.payment-btn').forEach(b => {
            b.style.background = '#f0f0f0';
            b.style.color = '#000';
        });
        this.style.background = '#ffc107';
        this.style.color = '#000';
    });
});
</script>

<style>
.payment-btn {
    flex:1;
    padding:15px;
    font-size:16px;
    cursor:pointer;
    border:none;
    border-radius:5px;
    background:#f0f0f0;
    text-align:center;
    user-select:none;
    transition: all 0.2s;
}
.payment-btn:hover {
    background:#e0e0e0;
}
.payment-container {
    display:flex;
    gap:10px;
}
</style>

<?php include 'includes/footer.php'; ?>
