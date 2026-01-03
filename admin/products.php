<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Fetch products with categories
$stmt = $pdo->query("
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    ORDER BY products.id DESC
");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Manage Products</h2>

<a href="product-add.php" class="btn btn-success mb-3">+ Add Product</a>
<a href="dashboard.php" class="btn btn-secondary mb-3">Back</a>

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Category</th>
    <th>Price (Rs)</th>
    <th>Stock</th>
    <th width="200">Actions</th>
</tr>
</thead>

<tbody>
<?php foreach ($products as $p): ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td>
        <?php if(!empty($p['image'])): ?>
            <img src="/EcoShop/<?= htmlspecialchars($p['image']) ?>" width="60">
        <?php else: ?>
            No Image
        <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($p['name']) ?></td>
    <td><?= htmlspecialchars($p['category_name'] ?? 'N/A') ?></td>
    <td><?= htmlspecialchars($p['price']) ?></td>
    <td><?= htmlspecialchars($p['stock']) ?></td>
    <td>
        <a href="product-edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="product-delete.php?id=<?= $p['id'] ?>"
           onclick="return confirm('Delete this product?')"
           class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</body>
</html>
