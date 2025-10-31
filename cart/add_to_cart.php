<?php
session_start();
require('../connect.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Метод не поддерживается']);
    exit();
}

if (!isset($_POST['item_id']) || !isset($_POST['item_type'])) {
    echo json_encode(['success' => false, 'message' => 'Недостаточно данных']);
    exit();
}

$item_id = intval($_POST['item_id']);
$item_type = $_POST['item_type'];
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

// Инициализируем корзину если ее нет
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [
        'products' => [],
        'services' => []
    ];
}

// Получаем информацию о товаре/услуге из базы
if ($item_type === 'product') {
    $query = "SELECT p.*, c.name_category 
              FROM products_for_event p 
              LEFT JOIN category c ON p.id_category = c.id_category 
              WHERE p.id_products_for_event = ?";
    $stmt = $link->prepare($query);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $item_data = [
            'id' => $product['id_products_for_event'],
            'title' => $product['name_products_for_event'],
            'price' => floatval($product['price']),
            'image' => $product['photo_products_for_event'],
            'category' => $product['name_category'],
            'class' => $product['class_of_product'],
            'description' => $product['description_products_for_event']
        ];
        
        // Проверяем, есть ли уже товар в корзине
        $item_exists = false;
        foreach ($_SESSION['cart']['products'] as &$item) {
            if ($item['id'] == $item_id) {
                $item['quantity'] += $quantity;
                $item_exists = true;
                break;
            }
        }
        
        if (!$item_exists) {
            $_SESSION['cart']['products'][] = [
                'id' => $item_id,
                'title' => $item_data['title'],
                'price' => $item_data['price'],
                'image' => $item_data['image'],
                'category' => $item_data['category'],
                'class' => $item_data['class'],
                'description' => $item_data['description'],
                'quantity' => $quantity,
                'added_at' => date('Y-m-d H:i:s')
            ];
        }
    }
} elseif ($item_type === 'service') {
    $query = "SELECT s.*, c.name_category 
              FROM services s 
              LEFT JOIN category c ON s.id_category = c.id_category 
              WHERE s.id = ?";
    $stmt = $link->prepare($query);
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $service = $result->fetch_assoc();
        $item_data = [
            'id' => $service['id'],
            'title' => $service['title'],
            'price' => floatval($service['price']),
            'image' => $service['image_url'],
            'category' => $service['name_category'],
            'description' => $service['description']
        ];
        
        // Проверяем, есть ли уже услуга в корзине
        $item_exists = false;
        foreach ($_SESSION['cart']['services'] as &$item) {
            if ($item['id'] == $item_id) {
                $item['quantity'] += $quantity;
                $item_exists = true;
                break;
            }
        }
        
        if (!$item_exists) {
            $_SESSION['cart']['services'][] = [
                'id' => $item_id,
                'title' => $item_data['title'],
                'price' => $item_data['price'],
                'image' => $item_data['image'],
                'category' => $item_data['category'],
                'description' => $item_data['description'],
                'quantity' => $quantity,
                'added_at' => date('Y-m-d H:i:s')
            ];
        }
    }
}

// Подсчитываем итоги
$total_items = 0;
$total_amount = 0;

foreach ($_SESSION['cart']['products'] as $item) {
    $total_items += $item['quantity'];
    $total_amount += $item['price'] * $item['quantity'];
}

foreach ($_SESSION['cart']['services'] as $item) {
    $total_items += $item['quantity'];
    $total_amount += $item['price'] * $item['quantity'];
}

echo json_encode([
    'success' => true,
    'message' => ($item_type === 'product' ? 'Товар' : 'Услуга') . ' добавлен в корзину!',
    'count' => $total_items,
    'total_amount' => $total_amount
]);
?>