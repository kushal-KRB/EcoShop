<?php
// Use mysqli connection for frontend
$conn = mysqli_connect("localhost", "root", "", "ecoshop_db");
if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Also create PDO for backend/admin if needed
try {
    $pdo = new PDO("mysql:host=localhost;dbname=ecoshop_db;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("PDO Connection Failed: ".$e->getMessage());
}
?>
