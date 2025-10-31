<?php
session_start();
require('../connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = intval($_POST['order_id']);
    $status = $link->real_escape_string($_POST['status']);
    
    $allowed_statuses = ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'];
    
    if (!in_array($status, $allowed_statuses)) {
        echo json_encode(['success' => false, 'message' => 'Неверный статус']);
        exit();
    }
    
    $query = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    
    if ($link->query($query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $link->error]);
    }
}
?>