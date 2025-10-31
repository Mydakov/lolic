<?php
// connect.php
$host = '127.0.0.1:3306';
$database = 'event';
$user = 'root'; // замените на вашего пользователя
$password = ''; // замените на ваш пароль

$link = mysqli_connect($host, $user, $password, $database);

if (!$link) {
    die('Ошибка подключения к базе данных: ' . mysqli_connect_error());
}

mysqli_set_charset($link, 'utf8');
?>