<?php
session_start();
require('../connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit();
}

if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    
    // Получаем данные товара
    $product_query = $link->query("SELECT * FROM products_for_event WHERE id_products_for_event = $product_id");
    $product = $product_query->fetch_assoc();
    
    // Получаем список категорий
    $categories_query = $link->query("SELECT * FROM category");
    $categories = [];
    while ($cat = $categories_query->fetch_assoc()) {
        $categories[] = $cat;
    }
    
    if ($product) {
        echo json_encode([
            'success' => true,
            'product' => $product,
            'categories' => $categories
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Товар не найден']);
    }
}
?>