<?php
session_start();
require('../connect.php');

if (!isset($_GET['action']) || !isset($_GET['id']) || !isset($_GET['type'])) {
    header("Location: ../index.php?page=shop-cart");
    exit();
}

$action = $_GET['action'];
$item_id = intval($_GET['id']);
$item_type = $_GET['type'];

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: ../index.php?page=shop-cart");
    exit();
}

$cart_key = $item_type === 'product' ? 'products' : 'services';

if (isset($_SESSION['cart'][$cart_key])) {
    foreach ($_SESSION['cart'][$cart_key] as &$item) {
        if ($item['id'] == $item_id) {
            if ($action == 'increase') {
                $item['quantity'] += 1;
            } elseif ($action == 'decrease') {
                if ($item['quantity'] > 1) {
                    $item['quantity'] -= 1;
                } else {
                    // Удаляем если количество становится 0
                    header("Location: ../cart/remove_from_cart.php?item_id=$item_id&item_type=$item_type");
                    exit();
                }
            }
            break;
        }
    }
}

header("Location: ../index.php?page=shop-cart");
exit();
?>