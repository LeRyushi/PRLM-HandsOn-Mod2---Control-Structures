<?php
include "header.php";  
require "footer.php";  

$prdt = [
    "Tree Toppers"      => 599,
    "Lanterns"          => 349,
    "Christmas Lights"  => 799,
    "Christmas Trees"   => 2999,
    "Ornaments"         => 199,
    "Wreaths"           => 899,
    "Nativity Figures"  => 1499
];

$category = "Decor"; 

$categoryInfo = match($category) {
    "Decor"   => "Beautiful decorations for your home.",
    "Lights"  => "Bright and festive Christmas lights.",
    "Figures" => "Traditional nativity and Christmas figures.",
    default   => "Explore our Christmas products!"
};
?>
<!DOCTYPE html>
<html>
<head>
    <title>Christmas Decoration Store</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<h2><?= $categoryInfo ?></h2>

<?php
$cntr = 0;

do {
    echo "<ul>";
    foreach ($prdt as $item => $price) {
        $uName = strtolower(str_replace(" ", "_", $item));
        echo "<li><a href='products/$uName.php'>$item</a>: ₱" . number_format($price, 2) . "</li>";
    }
    echo "</ul>";
    $cntr++;
} while ($cntr < 1);  
?>

</body>
</html>
