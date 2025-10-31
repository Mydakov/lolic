<?php
session_start();
require_once('../connect.php');

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Требуется авторизация']);
    exit();
}

if (!isset($_GET['order_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID заказа не указан']);
    exit();
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user']['id'];

try {
    // Проверяем, что заказ принадлежит пользователю
    $order_query = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
    $stmt = $link->prepare($order_query);
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $order_result = $stmt->get_result();
    
    if ($order_result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Заказ не найден']);
        exit();
    }
    
    $order = $order_result->fetch_assoc();
    
    // Получаем товары заказа (замените на вашу таблицу)
    $items_query = "SELECT * FROM order_items WHERE order_id = ?";
    $stmt = $link->prepare($items_query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $items_result = $stmt->get_result();
    
    $items = [];
    while ($row = $items_result->fetch_assoc()) {
        $items[] = $row;
    }
    
    echo json_encode([
        'success' => true, 
        'order' => $order, 
        'items' => $items
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $e->getMessage()]);
}
?>