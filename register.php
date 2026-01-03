<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$err = '';

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Validate username: alphabet only, max 10 chars
    if(!preg_match("/^[A-Za-z]{1,10}$/", $username)){
        $err = "Username must be alphabetic and max 10 characters.";
    }
    // 2. Validate password: must contain @ and a number
    elseif(!preg_match("/^(?=.*[0-9])(?=.*[@]).+$/", $password)){
        $err = "Password must contain at least one number and one '@'.";
    }
    else{
        // 3. Check username already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE name=? OR email=?");
        $stmt->execute([$username, $email]);
        if($stmt->rowCount() > 0){
            $err = "Username or Email already exists!";
        } else {
            // 4. Hash password and insert
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $insert->execute([$username,$email,$hash]);

            // 5. Set session
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user'] = $username;

            header("Location: index.php");
            exit;
        }
    }
}
?>
<div class="form-container">
    <h2>Register</h2>
    <?php if($err) echo "<div style='color:red;'>$err</div>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username (Alphabet max 10)" required><br>
        <input type="text" name="name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password (e.g., abc@123)" required><br>
        <button type="submit" name="register">Register</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>
