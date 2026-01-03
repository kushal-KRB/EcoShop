<?php
include 'includes/db.php';
include 'includes/header.php';
include 'includes/auth.php';

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM products");
if(!$result){
    die("<p style='color:red;text-align:center;'>Query failed: " . mysqli_error($conn) . "</p>");
}
?>

<h2 style="text-align:center; margin-top:30px;">Our Products</h2>
<div class="products-grid">
<?php 
if(mysqli_num_rows($result) == 0){
    echo "<p style='text-align:center;'>No products found.</p>";
} else {
    while($row = mysqli_fetch_assoc($result)):
        $name  = $row['name'] ?? "Unnamed Product";
        $price = $row['price'] ?? "0.00";
        $image = $row['image'] && file_exists("assets/images/".$row['image']) ? $row['image'] : "no-image.png";
?>
    <div class="product-card">
        <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" />
        <h3><?= $name ?></h3>
        <p>$<?= $price ?></p>
        <a class="button" href="cart.php?add=<?= $row['id'] ?>">Add to Cart</a>
    </div>
<?php 
    endwhile;
}
?>
</div>

<?php include 'includes/footer.php'; ?>
