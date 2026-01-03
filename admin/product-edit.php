<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// FETCH PRODUCT
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();

// FETCH CATEGORIES
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $cat = $_POST['category_id'];

    // CHECK IF IMAGE IS UPDATED
    if (!empty($_FILES['image']['name'])) {
        $newImage = "assets/images/" . time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../" . $newImage);

        // Update with image
        $stmt = $pdo->prepare("UPDATE products 
                               SET category_id=?, name=?, description=?, price=?, stock=?, image=? 
                               WHERE id=?");
        $stmt->execute([$cat,$name,$desc,$price,$stock,$newImage,$id]);
    } else {
        // Update without image
        $stmt = $pdo->prepare("UPDATE products 
                               SET category_id=?, name=?, description=?, price=?, stock=? 
                               WHERE id=?");
        $stmt->execute([$cat,$name,$desc,$price,$stock,$id]);
    }

    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Edit Product</h2>

<form method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control" required>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $product['category_id']==$c['id'] ? 'selected' : '' ?>>
                    <?= $c['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Product Name</label>
        <input name="name" value="<?= htmlspecialchars($product['name']) ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3"><?= $product['description'] ?></textarea>
    </div>

    <div class="mb-3">
        <label>Price (Rs)</label>
        <input type="number" name="price" value="<?= $product['price'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" value="<?= $product['stock'] ?>" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Current Image</label><br>
        <img src="../<?= $product['image'] ?>" width="120" class="rounded shadow-sm mb-3">
    </div>

    <div class="mb-3">
        <label>Upload New Image (optional)</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-warning">Update Product</button>
</form>

</body>
</html>
