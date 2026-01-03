<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// GET CATEGORIES
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $cat = $_POST['category_id'];

    // image upload
    $img = "assets/images/" . time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../" . $img);

    $stmt = $pdo->prepare("INSERT INTO products (category_id,name,description,price,stock,image)
                           VALUES (?,?,?,?,?,?)");

    $stmt->execute([$cat,$name,$desc,$price,$stock,$img]);

    header("Location: products.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Add New Product</h2>

<form method="post" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control" required>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Product Name</label>
        <input name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label>Price (Rs)</label>
        <input type="number" name="price" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Upload Image</label>
        <input type="file" name="image" class="form-control" required>
    </div>

    <button class="btn btn-primary">Add Product</button>
</form>

</body>
</html>
