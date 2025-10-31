<?php
session_start();
header('Content-Type: application/json');

if (!isset($_GET['id_prod_del'])) {
    echo json_encode(['success' => false, 'message' => 'Не указан ID товара']);
    exit();
}

$item_id = intval($_GET['id_prod_del']);

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Корзина пуста']);
    exit();
}

// Ищем и удаляем товар из корзины
$found = false;
foreach ($_SESSION['cart'] as $cart_key => $item) {
    if ($item['id'] == $item_id) {
        unset($_SESSION['cart'][$cart_key]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Переиндексируем
        $found = true;
        break;
    }
}

if ($found) {
    echo json_encode(['success' => true, 'message' => 'Товар удален из корзины']);
} else {
    echo json_encode(['success' => false, 'message' => 'Товар не найден в корзине']);
}
?>