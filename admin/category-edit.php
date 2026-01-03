<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// FETCH CATEGORY DATA
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $desc = $_POST['description'];

    $updateStmt = $pdo->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
    $updateStmt->execute([$name, $desc, $id]);

    header("Location: categories.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Edit Category</h2>

<form method="post">

    <div class="mb-3">
        <label>Name</label>
        <input name="name" class="form-control" value="<?= $cat['name'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3"><?= $cat['description'] ?></textarea>
    </div>

    <button class="btn btn-warning">Update Category</button>
</form>

</body>
</html>
