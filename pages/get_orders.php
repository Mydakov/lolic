<?php
session_start();
require('../connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit();
}

// Получаем параметры фильтрации
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
$date_from = isset($_GET['date_from']) ? $link->real_escape_string($_GET['date_from']) : null;
$date_to = isset($_GET['date_to']) ? $link->real_escape_string($_GET['date_to']) : null;
$status = isset($_GET['status']) ? $link->real_escape_string($_GET['status']) : null;

// Строим запрос с фильтрами
$query = "SELECT o.*, u.name as user_name 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          WHERE 1=1";

if ($user_id) {
    $query .= " AND o.user_id = $user_id";
}

if ($date_from) {
    $query .= " AND DATE(o.created_date) >= '$date_from'";
}

if ($date_to) {
    $query .= " AND DATE(o.created_date) <= '$date_to'";
}

if ($status) {
    $query .= " AND o.status = '$status'";
}

$query .= " ORDER BY o.created_date DESC";

$result = $link->query($query);
$orders = [];

while ($row = $result->fetch_assoc()) {
    $order_id = $row['id'];
    
    // Получаем услуги для заказа
    $services_query = "SELECT oi.*, s.title, s.description 
                      FROM order_items oi 
                      LEFT JOIN services s ON oi.service_id = s.id 
                      WHERE oi.order_id = $order_id";
    $services_result = $link->query($services_query);
    $services = [];
    
    while ($service = $services_result->fetch_assoc()) {
        $services[] = [
            'type' => 'service',
            'title' => $service['title'],
            'description' => $service['description'],
            'quantity' => $service['quantity'],
            'price' => $service['price'],
            'total' => $service['quantity'] * $service['price']
        ];
    }
    
    // Получаем товары для заказа
    $products_query = "SELECT opi.*, p.name_products_for_event as title, p.description_products_for_event as description 
                      FROM order_product_items opi 
                      LEFT JOIN products_for_event p ON opi.product_id = p.id_products_for_event 
                      WHERE opi.order_id = $order_id";
    $products_result = $link->query($products_query);
    $products = [];
    
    while ($product = $products_result->fetch_assoc()) {
        $products[] = [
            'type' => 'product',
            'title' => $product['title'],
            'description' => $product['description'],
            'quantity' => $product['quantity'],
            'price' => $product['price'],
            'total' => $product['quantity'] * $product['price']
        ];
    }
    
    // Объединяем все элементы заказа
    $order_items = array_merge($services, $products);
    
    $orders[] = [
        'id' => $row['id'],
        'user_id' => $row['user_id'],
        'user_name' => $row['user_name'],
        'status' => $row['status'],
        'created_date' => $row['created_date'],
        'total_amount' => $row['total_amount'],
        'items' => $order_items
    ];
}

echo json_encode([
    'success' => true,
    'orders' => $orders
]);
?>