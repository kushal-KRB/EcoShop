<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Category Management</h2>

<a href="category-add.php" class="btn btn-primary mb-3">+ Add Category</a>
<a href="products.php" class="btn btn-secondary mb-3">Back to Products</a>

<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th width="150">Actions</th>
</tr>
</thead>

<tbody>
<?php foreach($categories as $c): ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= $c['name'] ?></td>
    <td><?= $c['description'] ?></td>
    <td>
        <a href="category-edit.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="category-delete.php?id=<?= $c['id'] ?>" 
           onclick="return confirm('Delete category?')"
           class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>

</table>

</body>
</html>
