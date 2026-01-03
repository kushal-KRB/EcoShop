<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';
include 'includes/auth.php'; // ensures only logged-in users can access cart

// ADD TO CART
if(isset($_GET['add'])){
    $id = intval($_GET['add']);
    $qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;

    if($qty < 1) $qty = 1;

    if(!isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id] = $qty;
    } else {
        $_SESSION['cart'][$id] += $qty;
    }
}

// UPDATE QUANTITY
if(isset($_POST['update'])){
    foreach($_POST['qty'] as $id => $newQty){
        $newQty = intval($newQty);
        if($newQty > 0){
            $_SESSION['cart'][$id] = $newQty;
        }
    }
}

// REMOVE ITEM
if(isset($_GET['remove'])){
    $id = intval($_GET['remove']);
    unset($_SESSION['cart'][$id]);
}
?>

<div class="cart-container">
<h2>Your Shopping Cart</h2>

<?php
if(empty($_SESSION['cart'])){
    echo "<p>Your cart is empty.</p>";
    include 'includes/footer.php';
    exit;
}

$total = 0;
?>

<form method="POST">

<?php
foreach($_SESSION['cart'] as $id => $qty){

    $product = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    if(mysqli_num_rows($product) == 0) continue;
    $row = mysqli_fetch_assoc($product);

    $name = $row['name'];
    $price = $row['price'];
    
    // FIX IMAGE PATH
    $imagePath = (!empty($row['image']) && file_exists($row['image']))
                 ? $row['image']
                 : "assets/images/no-image.png";

    $subtotal = $price * $qty;
    $total += $subtotal;
?>

<div class="cart-item">
    <img src="<?= $imagePath ?>" alt="<?= $name ?>">

    <div>
        <h3><?= $name ?></h3>
        <p>$<?= number_format($price, 2) ?></p>
    </div>

    <div>
        <input type="number" 
               name="qty[<?= $id ?>]" 
               value="<?= $qty ?>" 
               min="1" 
               class="qty-input">
    </div>

    <div>
        <p>$<?= number_format($subtotal, 2) ?></p>
    </div>

    <div>
        <a href="cart.php?remove=<?= $id ?>" 
           style="color:red; font-weight:bold;">Remove</a>
    </div>
</div>

<?php } ?>

<button type="submit" name="update" class="button">Update Cart</button>

<div class="cart-total">
    Total: $<?= number_format($total, 2) ?>
</div>

</form>

<a href="checkout.php" class="button" style="margin-top:20px;">Proceed to Checkout</a>

</div>

<?php include 'includes/footer.php'; ?>
