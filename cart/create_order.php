<?php
session_start();
require('../connect.php');

header('Content-Type: application/json');

// Проверяем авторизацию
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
    echo json_encode(['success' => false, 'message' => 'Для оформления заказа необходимо авторизоваться']);
    exit();
}

// Проверяем, что корзина не пуста
if (!isset($_SESSION['cart']) || 
    (empty($_SESSION['cart']['products']) && empty($_SESSION['cart']['services']))) {
    echo json_encode(['success' => false, 'message' => 'Корзина пуста']);
    exit();
}

$user_id = $_SESSION['user']['id'];
$total_amount = 0;

// Рассчитываем общую сумму
if (isset($_SESSION['cart']['products'])) {
    foreach ($_SESSION['cart']['products'] as $product) {
        $total_amount += $product['price'] * $product['quantity'];
    }
}

if (isset($_SESSION['cart']['services'])) {
    foreach ($_SESSION['cart']['services'] as $service) {
        $total_amount += $service['price'] * $service['quantity'];
    }
}

// Начинаем транзакцию
mysqli_begin_transaction($link);

try {
    // Создаем заказ
    $stmt = mysqli_prepare($link, "INSERT INTO orders (user_id, total_amount, status, created_date) VALUES (?, ?, 'pending', NOW())");
    mysqli_stmt_bind_param($stmt, "id", $user_id, $total_amount);
    mysqli_stmt_execute($stmt);
    $order_id = mysqli_insert_id($link);
    mysqli_stmt_close($stmt);

    // Добавляем услуги в заказ
    if (isset($_SESSION['cart']['services']) && !empty($_SESSION['cart']['services'])) {
        $stmt_service = mysqli_prepare($link, "INSERT INTO order_items (order_id, service_id, quantity, price) VALUES (?, ?, ?, ?)");
        
        foreach ($_SESSION['cart']['services'] as $service) {
            $service_id = $service['id'];
            mysqli_stmt_bind_param($stmt_service, "iiid", $order_id, $service_id, $service['quantity'], $service['price']);
            mysqli_stmt_execute($stmt_service);
        }
        mysqli_stmt_close($stmt_service);
    }

    // Добавляем товары в заказ
    if (isset($_SESSION['cart']['products']) && !empty($_SESSION['cart']['products'])) {
        $stmt_product = mysqli_prepare($link, "INSERT INTO order_product_items (order_id, product_id, quantity, price, created_at) VALUES (?, ?, ?, ?, NOW())");
        
        foreach ($_SESSION['cart']['products'] as $product) {
            $product_id = $product['id'];
            mysqli_stmt_bind_param($stmt_product, "iiid", $order_id, $product_id, $product['quantity'], $product['price']);
            mysqli_stmt_execute($stmt_product);
        }
        mysqli_stmt_close($stmt_product);
    }

    // Подтверждаем транзакцию
    mysqli_commit($link);

    // Формируем сообщение о заказе
    $message = "Заказ успешно оформлен! Номер вашего заказа: #" . $order_id . "\n\n";
    
    $order_details = "";
    if (isset($_SESSION['cart']['services']) && !empty($_SESSION['cart']['services'])) {
        $order_details .= "Услуги:\n";
        foreach ($_SESSION['cart']['services'] as $service) {
            $order_details .= "• " . $service['title'] . " - " . $service['quantity'] . " шт. x " . 
                            number_format($service['price'], 0, ',', ' ') . " ₽\n";
        }
        $order_details .= "\n";
    }
    
    if (isset($_SESSION['cart']['products']) && !empty($_SESSION['cart']['products'])) {
        $order_details .= "Товары:\n";
        foreach ($_SESSION['cart']['products'] as $product) {
            $order_details .= "• " . $product['title'] . " - " . $product['quantity'] . " шт. x " . 
                            number_format($product['price'], 0, ',', ' ') . " ₽\n";
        }
    }
    
    $message .= $order_details . "\nОбщая сумма: " . number_format($total_amount, 0, ',', ' ') . " ₽";

    // Очищаем корзину
    unset($_SESSION['cart']);

    echo json_encode([
        'success' => true, 
        'message' => $message,
        'order_id' => $order_id,
        'total_amount' => $total_amount,
        'order_details' => $order_details
    ]);

} catch (Exception $e) {
    // Откатываем транзакцию в случае ошибки
    mysqli_rollback($link);
    
    error_log("Order creation error: " . $e->getMessage());
    
    echo json_encode([
        'success' => false, 
        'message' => 'Ошибка при создании заказа. Пожалуйста, попробуйте еще раз.'
    ]);
}
?>