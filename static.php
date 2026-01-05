<?php
function testStatic() {
    static $count = 0;
    $count++;
    echo "This function has been called $count times.<br>";
}
testStatic();
testStatic();
testStatic();
testStatic();
testStatic();
// Write a function addTax($price) that adds global tax rate to the given product
$taxRate = 0.07; // 7% tax rate
function addTax($price) {
    global $taxRate;
    $totalPrice = $price + ($price * $taxRate);
    return $totalPrice;
}
$productPrice = 100; // Example product price
$totalPrice = addTax($productPrice);
echo "Total price after tax: $" . number_format($totalPrice, 2) .
"<br>";

?>