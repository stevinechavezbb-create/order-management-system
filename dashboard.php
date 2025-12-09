<?php
session_start();
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Order System</title>
    <meta charset="utf-8">
</head>
<body>
    <h2>Dashboard</h2>
    <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>!</p>
    <ul>
        <li><a href="order.php">Place Order / Order System</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>