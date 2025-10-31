<?php
// index.php (корневая папка)
session_start();
require('connect.php');

// Определяем маршрутизацию
$page = isset($_GET['page']) ? $_GET['page'] : 'main';

$routes = [
    'main' => 'pages/main.php',
    'service-details' => 'pages/service-details.php',
    'shop-cart' => 'pages/shop-cart.php',
    'catalog' => 'pages/catalog.php',
    'packages' => 'pages/packages.php',
    'login' => 'pages/login.php',
    'register' => 'pages/register.php',
    'user_profile' => 'pages/user_profile.php',
    'admin_profile' => 'pages/admin_profile.php',
    'save_feedback' => 'pages/save_feedback.php',
    '404-error' => 'pages/404-error.php'
];

// Подключаем header
if (file_exists('pages/header.php')) {
    require('pages/header.php');
} else {
    die('Файл header.php не найден');
}

// Подключаем запрошенную страницу
if (isset($routes[$page]) && file_exists($routes[$page])) {
    require($routes[$page]);
} else {
    // Если страница не найдена, показываем главную
    if (file_exists('pages/main.php')) {
        require('pages/main.php');
    } else {
        echo '<div class="container mt-5"><div class="alert alert-danger">Главная страница не найдена</div></div>';
    }
}

// Подключаем footer
if (file_exists('pages/footer.php')) {
    require('pages/footer.php');
}
?>