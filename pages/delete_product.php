<?php
session_start();
require('../connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit();
}

if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    
    $query = "DELETE FROM products_for_event WHERE id_products_for_event = $product_id";
    
    if ($link->query($query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $link->error]);
    }
}
?>