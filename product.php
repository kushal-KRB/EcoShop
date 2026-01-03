<?php
require 'includes/db.php';
require 'includes/header.php';
require 'includes/auth.php';

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if(!$product){
    echo "<p>Product not found!</p>";
    exit();
}
?>

<div class="product-detail">
    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="product-img">
    <h2><?= $product['name'] ?></h2>
    <p><?= $product['description'] ?></p>
    <h4>Rs <?= $product['price'] ?></h4>

    <form method="POST" action="cart.php">
        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
        <input type="number" name="quantity" value="1" min="1">
        <button type="submit" name="add_to_cart">Add to Cart</button>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
