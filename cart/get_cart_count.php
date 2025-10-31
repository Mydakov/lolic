<?php
session_start();
header('Content-Type: application/json');

$total_items = 0;
$total_amount = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart']['products'] as $product) {
        $total_items += $product['quantity'];
        $total_amount += $product['price'] * $product['quantity'];
    }
    foreach ($_SESSION['cart']['services'] as $service) {
        $total_items += $service['quantity'];
        $total_amount += $service['price'] * $service['quantity'];
    }
}

echo json_encode([
    'success' => true,
    'count' => $total_items,
    'total_amount' => $total_amount
]);
?>