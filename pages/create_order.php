<?php
session_start();
require('../connect.php');

header('Content-Type: application/json');

// Проверяем авторизацию пользователя
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Для оформления заказа необходимо авторизоваться']);
    exit();
}

// Проверяем, что корзина не пуста
if (!isset($_SESSION['cart']) || 
    (empty($_SESSION['cart']['products']) && empty($_SESSION['cart']['services']))) {
    echo json_encode(['success' => false, 'message' => 'Корзина пуста']);
    exit();
}

try {
    $link->begin_transaction();
    
    $user_id = $_SESSION['user_id'];
    $total_amount = 0;
    
    // Рассчитываем общую сумму
    foreach ($_SESSION['cart']['products'] as $product) {
        $total_amount += $product['price'] * $product['quantity'];
    }
    foreach ($_SESSION['cart']['services'] as $service) {
        $total_amount += $service['price'] * $service['quantity'];
    }
    
    // Создаем заказ
    $order_query = "INSERT INTO orders (user_id, total_amount, status, created_at) 
                   VALUES (?, ?, 'pending', NOW())";
    $stmt = $link->prepare($order_query);
    $stmt->bind_param("id", $user_id, $total_amount);
    $stmt->execute();
    $order_id = $link->insert_id;
    
    // Добавляем товары в заказ
    foreach ($_SESSION['cart']['products'] as $product) {
        $product_query = "INSERT INTO order_products (order_id, product_id, quantity, price) 
                         VALUES (?, ?, ?, ?)";
        $stmt = $link->prepare($product_query);
        $stmt->bind_param("iiid", $order_id, $product['id'], $product['quantity'], $product['price']);
        $stmt->execute();
    }
    
    // Добавляем услуги в заказ
    foreach ($_SESSION['cart']['services'] as $service) {
        $service_query = "INSERT INTO order_services (order_id, service_id, quantity, price) 
                         VALUES (?, ?, ?, ?)";
        $stmt = $link->prepare($service_query);
        $stmt->bind_param("iiid", $order_id, $service['id'], $service['quantity'], $service['price']);
        $stmt->execute();
    }
    
    $link->commit();
    
    // Очищаем корзину
    unset($_SESSION['cart']);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Заказ успешно оформлен! Номер вашего заказа: ' . $order_id,
        'order_id' => $order_id
    ]);
    
} catch (Exception $e) {
    $link->rollback();
    echo json_encode(['success' => false, 'message' => 'Ошибка при оформлении заказа: ' . $e->getMessage()]);
}
?>