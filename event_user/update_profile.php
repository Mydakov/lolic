<?php
session_start();
require('../connect.php');

if (!isset($_SESSION['user'])) {
    header('Location: ../index.php?page=login');
    exit();
}

$user_id = $_SESSION['user']['id'];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Проверяем обязательные поля
if (empty($name) || empty($email)) {
    $_SESSION['error_profile'] = 'Поля имя и email обязательны для заполнения';
    header('Location: ../index.php?page=user_profile&tab=edit');
    exit();
}

// Проверяем email на уникальность
$check_email = $link->query("SELECT id FROM users WHERE email = '$email' AND id != '$user_id'");
if (mysqli_num_rows($check_email) > 0) {
    $_SESSION['error_profile'] = 'Пользователь с таким email уже существует';
    header('Location: ../index.php?page=user_profile&tab=edit');
    exit();
}

// Если меняется пароль
if (!empty($new_password)) {
    if (empty($current_password)) {
        $_SESSION['error_profile'] = 'Для смены пароля введите текущий пароль';
        header('Location: ../index.php?page=user_profile&tab=edit');
        exit();
    }
    
    if ($new_password !== $confirm_password) {
        $_SESSION['error_profile'] = 'Новые пароли не совпадают';
        header('Location: ../index.php?page=user_profile&tab=edit');
        exit();
    }
    
    if (strlen($new_password) < 6) {
        $_SESSION['error_profile'] = 'Пароль должен содержать минимум 6 символов';
        header('Location: ../index.php?page=user_profile&tab=edit');
        exit();
    }
    
    // Проверяем текущий пароль
    $user_query = $link->query("SELECT password_hash FROM users WHERE id = '$user_id'");
    $user = mysqli_fetch_assoc($user_query);
    
    if (!password_verify($current_password, $user['password_hash'])) {
        $_SESSION['error_profile'] = 'Текущий пароль указан неверно';
        header('Location: ../index.php?page=user_profile&tab=edit');
        exit();
    }
    
    // Хэшируем новый пароль
    $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    $update_query = "UPDATE users SET name = '$name', email = '$email', password_hash = '$new_password_hash' WHERE id = '$user_id'";
} else {
    $update_query = "UPDATE users SET name = '$name', email = '$email' WHERE id = '$user_id'";
}

// Выполняем обновление
if ($link->query($update_query)) {
    // Обновляем данные в сессии
    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['email'] = $email;
    
    $_SESSION['message_profile'] = 'Профиль успешно обновлен';
    header('Location: ../index.php?page=user_profile&tab=profile');
    exit();
} else {
    $_SESSION['error_profile'] = 'Ошибка при обновлении профиля';
    header('Location: ../index.php?page=user_profile&tab=edit');
    exit();
}
?>