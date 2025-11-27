<?php
session_start();
include "../header.php";
require "../footer.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product'])) {
    $product = $_POST['product'];
    $price = $_POST['price'];
    $_SESSION['cart'][] = ['name' => $product, 'price' => $price];
    $message = "$product has been added to your cart!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tree Toppers - Christmas Store</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<h1>Tree Toppers</h1>
<p>Decorative tree toppers to complete your Christmas tree.</p>
<p>Price: ₱599.00</p>

<?php if (isset($message)) echo "<p>$message</p>"; ?>

<form method="post" action="">
    <input type="hidden" name="product" value="Tree Toppers">
    <input type="hidden" name="price" value="599">
    <button type="submit" class="button">Add to Cart</button>
</form>

<a href="../index.php" class="button">Back to Store</a>

</body>
</html>
