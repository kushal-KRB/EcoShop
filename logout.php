<?php
session_start();
session_unset();
session_destroy();

// Redirect to user login page
header("Location: login.php");
exit;
?>
