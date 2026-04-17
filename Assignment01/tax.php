<?php

// Variables
$phoneModel = "iPhone 14";
$basePrice = 200000;
$isImported = true;

// If-Else Logic
if ($isImported) {
    $tax = $basePrice * 0.20; // 20% tax
} else {
    $tax = 0;
}

// Final Price
$finalPrice = $basePrice + $tax;

// Output
echo "<h1>The final price for the $phoneModel is Rs. $finalPrice</h1>";

?>