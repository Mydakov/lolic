<?php
session_start();
require('../connect.php');

// ОТЛАДКА - записываем в лог
error_log("=== DELETE_USER CALLED ===");
error_log("GET user_id: " . ($_GET['user_id'] ?? 'NOT SET'));
error_log("Session user_id: " . ($_SESSION['user']['id'] ?? 'NOT SET'));
error_log("Session user_role: " . ($_SESSION['user']['role'] ?? 'NOT SET'));

// Убедимся что заголовок установлен
header('Content-Type: application/json');

// Проверка авторизации
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 1) {
    error_log("ACCESS DENIED");
    echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
    exit();
}

if (isset($_GET['user_id'])) {
    $user_id = intval($_GET['user_id']);
    error_log("Deleting user ID: " . $user_id);
    
    // Нельзя удалить себя
    if ($user_id == $_SESSION['user']['id']) {
        error_log("Cannot delete self");
        echo json_encode(['success' => false, 'message' => 'Нельзя удалить свой аккаунт']);
        exit();
    }
    
    // Проверяем, что пользователь не администратор
    $check_query = $link->query("SELECT role FROM users WHERE id = $user_id");
    if ($check_query && $check_query->num_rows > 0) {
        $user = $check_query->fetch_assoc();
        
        if ($user['role'] == 1) {
            error_log("Cannot delete admin");
            echo json_encode(['success' => false, 'message' => 'Нельзя удалить администратора']);
            exit();
        }
    }
    
    // Удаляем пользователя
    $delete_query = "DELETE FROM users WHERE id = $user_id";
    error_log("SQL: " . $delete_query);
    
    if ($link->query($delete_query)) {
        error_log("User deleted successfully");
        echo json_encode(['success' => true, 'message' => 'Пользователь удален']);
    } else {
        error_log("SQL Error: " . $link->error);
        echo json_encode(['success' => false, 'message' => 'Ошибка базы данных: ' . $link->error]);
    }
} else {
    error_log("No user_id parameter");
    echo json_encode(['success' => false, 'message' => 'Не указан ID пользователя']);
}

// Закрываем соединение
$link->close();
exit();
?>