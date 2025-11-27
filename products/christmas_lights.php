<?php
session_start();
include "../header.php";
require "../footer.php";

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prdct'])) {
    $prdct = $_POST['prdct'];
    $prce = $_POST['prce'];
    $_SESSION['cart'][] = ['name' => $prdct, 'prce' => $prce];
    $mssg = "$prdct has been added to your cart!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lanterns - Christmas Store</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

<h1>Christmas Lights</h1>
<p>Bright and colorful lights to make your Christmas magical.</p>
<p>Price: ₱799.00</p>

<?php if (isset($mssg)) echo "<p>$mssg</p>"; ?>

<form method="post" action="">
    <input type="hidden" name="prdct" value="Tree Toppers">
    <input type="hidden" name="prce" value="599">
    <button type="submit" class="button">Add to Cart</button>
</form>

<a href="../index.php" class="button">Back to Store</a>

</body>
</html>
