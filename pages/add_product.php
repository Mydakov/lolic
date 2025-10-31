<?php
session_start();
require('../connect.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
     header('Location: index.php?page=login');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $link->real_escape_string($_POST['name']);
    $category_id = intval($_POST['category_id']);
    $price = intval($_POST['price']);
    $class = $link->real_escape_string($_POST['class']);
    $description = $link->real_escape_string($_POST['description']);
    
    // Обработка загрузки изображения
    $photo_path = 'assets/products/default.jpg';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_dir = '../../assets/products/';
        $file_extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $file_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $file_path)) {
            $photo_path = 'assets/products/' . $file_name;
        }
    }
    
    $query = "INSERT INTO products_for_event (name_products_for_event, photo_products_for_event, description_products_for_event, id_category, price, class_of_product) 
              VALUES ('$name', '$photo_path', '$description', $category_id, $price, '$class')";
    
    if ($link->query($query)) {
        $_SESSION['message'] = 'Товар успешно добавлен';
    } else {
        $_SESSION['error'] = 'Ошибка добавления товара: ' . $link->error;
    }
    
    header('Location: ../index.php?page=admin_profile&tab=catalog');
    exit();
}
?>