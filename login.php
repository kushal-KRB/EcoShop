<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$err = '';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE name=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = $user['name'];
        header("Location: index.php");
        exit;
    } else {
        $err = "User not found or password incorrect!";
    }
}
?>
<div class="form-container">
    <h2>Login</h2>
    <?php if($err) echo "<div style='color:red;'>$err</div>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register Here</a></p>
</div>
<?php include 'includes/footer.php'; ?>
