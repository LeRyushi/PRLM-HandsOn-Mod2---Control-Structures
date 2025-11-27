<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Christmas Decoration Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<header>
    <h1>🎄 Christmas Decoration Store</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="cart.php">Cart (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a>
    </nav>
    <hr>
</header>
