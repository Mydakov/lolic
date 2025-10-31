<?php
session_start();
require('../connect.php');

if ($_POST['email'] && $_POST['password']) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = mysqli_prepare($link, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'], 
            'email' => $user['email'],
            'role' => $user['role']
        ];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['logged_in'] = true;
        
        // Добавляем информацию о роли
        $is_admin = ($user['role'] == 1);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Авторизация успешна',
            'is_admin' => $is_admin
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Неверный email или пароль']);
    }
    
    mysqli_stmt_close($stmt);
} else {
    echo json_encode(['success' => false, 'message' => 'Не все поля заполнены']);
}
?>