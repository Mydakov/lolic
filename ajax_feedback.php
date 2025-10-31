<?php
// ajax_feedback.php
require('connect.php');

// Установка правильных заголовков ПЕРВЫМИ
header('Content-Type: application/json; charset=utf-8');

// Отключить вывод ошибок в продакшене
error_reporting(0);
ini_set('display_errors', 0);

try {
    // Проверка метода запроса
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Метод не поддерживается');
    }

    // Получение данных из POST запроса
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    // Валидация данных
    if (empty($name)) {
        throw new Exception('Поле "Имя" обязательно для заполнения');
    }

    if (empty($email)) {
        throw new Exception('Поле "Email" обязательно для заполнения');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Некорректный email адрес');
    }

    if (empty($message)) {
        throw new Exception('Поле "Сообщение" обязательно для заполнения');
    }

    // Очистка данных
    $name = htmlspecialchars(trim($name));
    $email = htmlspecialchars(trim($email));
    $message = htmlspecialchars(trim($message));

    // Подготовка и выполнение запроса
    $stmt = $link->prepare("INSERT INTO feedback_requests (name, email, message) VALUES (?, ?, ?)");
    
    if (!$stmt) {
        throw new Exception('Ошибка подготовки запроса к БД');
    }

    $stmt->bind_param("sss", $name, $email, $message);
    $result = $stmt->execute();

    if (!$result) {
        throw new Exception('Ошибка сохранения данных в БД: ' . $stmt->error);
    }

    // Успешный ответ
    $response = [
        'success' => true,
        'message' => 'Ваше сообщение успешно отправлено! Мы свяжемся с вами в ближайшее время.'
    ];

    echo json_encode($response);

} catch (Exception $e) {
    // Обработка ошибок
    $response = [
        'success' => false,
        'message' => 'Ошибка: ' . $e->getMessage()
    ];
    
    echo json_encode($response);
}

// Завершаем выполнение
exit();
?>