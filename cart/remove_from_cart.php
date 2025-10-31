<?php
session_start();
require('../connect.php');

if (!isset($_GET['item_id']) || !isset($_GET['item_type'])) {
    header("Location: ../index.php?page=shop-cart");
    exit();
}

$item_id = intval($_GET['item_id']);
$item_type = $_GET['item_type'];
$cart_key = $item_type === 'product' ? 'products' : 'services';

if (isset($_SESSION['cart'][$cart_key])) {
    foreach ($_SESSION['cart'][$cart_key] as $index => $item) {
        if ($item['id'] == $item_id) {
            array_splice($_SESSION['cart'][$cart_key], $index, 1);
            break;
        }
    }
}

header("Location: ../index.php?page=shop-cart");
exit();
?>