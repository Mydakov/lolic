<?php
session_start();
require('../connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
     header('Location: index.php?page=login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = intval($_POST['product_id']);
    $name = $link->real_escape_string($_POST['name']);
    $category_id = intval($_POST['category_id']);
    $price = intval($_POST['price']);
    $class = $link->real_escape_string($_POST['class']);
    $description = $link->real_escape_string($_POST['description']);
    
    // Получаем текущие данные товара
    $current_query = $link->query("SELECT photo_products_for_event FROM products_for_event WHERE id_products_for_event = $product_id");
    $current_data = $current_query->fetch_assoc();
    $photo_path = $current_data['photo_products_for_event'];
    
    // Обработка загрузки нового изображения
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = '../../assets/products/';
        $file_extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $file_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $file_path)) {
            $photo_path = 'assets/products/' . $file_name;
        }
    }
    
    $query = "UPDATE products_for_event SET 
              name_products_for_event = '$name',
              photo_products_for_event = '$photo_path',
              description_products_for_event = '$description',
              id_category = $category_id,
              price = $price,
              class_of_product = '$class'
              WHERE id_products_for_event = $product_id";
    
    if ($link->query($query)) {
        $_SESSION['message'] = 'Товар успешно обновлен';
    } else {
        $_SESSION['error'] = 'Ошибка обновления товара: ' . $link->error;
    }
    
   header('Location: ../index.php?page=admin_profile&tab=catalog');
    exit();
}
?>