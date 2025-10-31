<?php
session_start();
require('../connect.php');

// получение данных из формы
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$agree = isset($_POST['agree']) ? $_POST['agree'] : '';

// проверка почты
$sql_user_email = mysqli_query($link, "SELECT * FROM `users` WHERE `email` = '$email'");

if (mysqli_num_rows($sql_user_email) > 0) {
    $_SESSION['error_email'] = 'Пользователь с таким email уже существует';
} elseif (empty($name)) {
    $_SESSION['error_name'] = 'Пожалуйста, введите ваше имя';
} elseif (strlen($name) < 2) {
    $_SESSION['error_name'] = 'Имя должно содержать минимум 2 символа';
} elseif (empty($email)) {
    $_SESSION['error_email'] = 'Пожалуйста, введите email';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_email'] = 'Пожалуйста, введите корректный email';
} elseif (empty($password)) {
    $_SESSION['error_password'] = 'Пожалуйста, введите пароль';
} elseif (strlen($password) < 6) {
    $_SESSION['error_password'] = 'Пароль должен содержать минимум 6 символов';
} elseif (empty($agree)) {
    $_SESSION['error_agree'] = "Необходимо согласие на обработку персональных данных";
} else {
    // Хэшируем пароль
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Добавляем пользователя с role = 0 по умолчанию
    $stmt = mysqli_prepare($link, "INSERT INTO `users` (`name`, `email`, `password_hash`, `role`) VALUES (?, ?, ?, 0)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password_hash);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = 'Регистрация прошла успешно! Теперь вы можете войти.';
        header('Location: ../index.php?page=login');
        exit();
    } else {
        $_SESSION['error_general'] = 'Ошибка при регистрации. Попробуйте еще раз.';
    }
    mysqli_stmt_close($stmt);
}

// Сохраняем введенные данные для повторного заполнения формы
$_SESSION['old_name'] = $name;
$_SESSION['old_email'] = $email;

header('Location: ../index.php?page=register');
exit();
?>