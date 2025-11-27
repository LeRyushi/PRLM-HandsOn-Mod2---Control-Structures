<?php
session_start();
include "../header.php";
require "../footer.php";

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product'])) {
    $_SESSION['cart'][] = ['name' => $_POST['product'], 'price' => $_POST['price']];
    $message = "{$_POST['product']} has been added to your cart!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nativity Figures - Christmas Store</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<h1>Nativity Figures</h1>
<p>Traditional nativity figures to celebrate Christmas.</p>
<p>Price: ₱1,499.00</p>

<?php if (isset($message)) echo "<p>$message</p>"; ?>

<form method="post" action="">
    <input type="hidden" name="product" value="Nativity Figures">
    <input type="hidden" name="price" value="1499">
    <button type="submit" class="button">Add to Cart</button>
</form>

<a href="../index.php" class="button">Back to Store</a>

</body>
</html>
