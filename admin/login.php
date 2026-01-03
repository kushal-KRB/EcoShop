<?php
session_start();

/* 🔥 FORCE RESET OLD SESSIONS */
session_unset();
session_destroy();
session_start();

include '../includes/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // TEMP SIMPLE ADMIN LOGIN
    if ($username === "admin" && $password === "admin123") {
    $_SESSION['admin'] = $username;
    header("Location: dashboard.php");
    exit;
}
 else {
        $error = "Invalid admin username or password";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

<h2>Admin Login</h2>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

</body>
</html>
