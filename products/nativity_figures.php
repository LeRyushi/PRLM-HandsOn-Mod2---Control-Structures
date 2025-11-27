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
<h1>Nativity Figures</h1>
<p>Hand-painted nativity figures that capture the warmth of the first Christmas — finely detailed, timeless, and perfect as the centerpiece of your holiday display.</p>
<p>Price: ₱1,499.00</p>

<?php if (isset($mssg)) echo "<p>$mssg</p>"; ?>

<form method="post" action="">
    <input type="hidden" name="prdct" value="Tree Toppers">
    <input type="hidden" name="prce" value="599">
    <button type="submit" class="button">Add to Cart</button>
</form>

<a href="../index.php" class="button">Back to Store</a>

</body>
</html>

