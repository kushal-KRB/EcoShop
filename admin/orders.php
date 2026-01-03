<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders</title>
    <style>
        table { width:100%; border-collapse:collapse; }
        th, td { padding:10px; border:1px solid #ccc; text-align:center; }
        select { padding:5px; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Customer Orders</h2>

<table>
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Phone</th>
        <th>Total</th>
        <th>Payment</th>
        <th>Status</th>
        <th>Update</th>
    </tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td>#<?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['customer_name']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td>Rs <?= number_format($row['total'],2) ?></td>
    <td><?= $row['payment_method'] ?></td>
    <td><?= $row['status'] ?></td>

    <td>
        <form method="POST" action="update_order_status.php">
            <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
            <select name="status">
                <option <?= $row['status']=="Pending"?"selected":"" ?>>Pending</option>
                <option <?= $row['status']=="On the Way"?"selected":"" ?>>On the Way</option>
                <option <?= $row['status']=="Delivered"?"selected":"" ?>>Delivered</option>
            </select>
            <button type="submit">Update</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
