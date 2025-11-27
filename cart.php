<?php
session_start();
include "header.php";
require "footer.php";

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Clear Cart action
if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
    $message = "Your cart has been cleared!";
}

$cart = $_SESSION['cart'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - Christmas Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<h1>Your Cart</h1>

<?php if (isset($message)) echo "<p>$message</p>"; ?>

<?php if (empty($cart)): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Product</th>
            <th>Price</th>
        </tr>
        <?php 
        $total = 0;
        foreach ($cart as $item): 
            $total += $item['price'];
        ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td>₱<?= number_format($item['price'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <th>Total</th>
            <th>₱<?= number_format($total, 2) ?></th>
        </tr>
    </table>

    <!-- Clear Cart Button -->
    <form method="post" action="">
        <button type="submit" name="clear_cart" class="button">Clear Cart</button>
    </form>
<?php endif; ?>

<a href="index.php" class="button">Continue Shopping</a>

</body>
</html>
