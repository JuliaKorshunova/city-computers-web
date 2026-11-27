<?php
header('Content-Type: application/json');
session_start();

require_once 'db.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
    exit;
}

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');
$confirm_password = trim($data['confirm_password'] ?? '');

$errors = [];

if (empty($name)) {
    $errors[] = 'Имя обязательно для заполнения';
} elseif (strlen($name) < 2) {
    $errors[] = 'Имя должно содержать минимум 2 символа';
} elseif (strlen($name) > 100) {
    $errors[] = 'Имя не должно превышать 100 символов';
}

if (empty($email)) {
    $errors[] = 'Email обязателен для заполнения';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный email адрес';
} elseif (strlen($email) > 100) {
    $errors[] = 'Email не должен превышать 100 символов';
}

if (empty($password)) {
    $errors[] = 'Пароль обязателен для заполнения';
} elseif (strlen($password) < 8) {
    $errors[] = 'Пароль должен содержать минимум 8 символов';
} elseif (strlen($password) > 100) {
    $errors[] = 'Пароль не должен превышать 100 символов';
} elseif (!preg_match('/[a-zA-Z]/', $password) || !preg_match('/\d/', $password)) {
    $errors[] = 'Пароль должен содержать хотя бы одну букву и одну цифру';
}

if (empty($confirm_password)) {
    $errors[] = 'Подтверждение пароля обязательно';
} elseif ($password !== $confirm_password) {
    $errors[] = 'Пароли не совпадают';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// Проверяем уникальность email
$check_query = "SELECT id FROM users WHERE email = '$email'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Пользователь с таким email уже существует'  
    ]);
    exit;
}

// Хэшируем пароль
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

if (!$hashedPassword) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Ошибка при обработке пароля']);
    exit;
}

// Сохраняем пользователя
$query = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashedPassword', 'user')";

if (mysqli_query($conn, $query)) {
    $user_id = mysqli_insert_id($conn);  //получает ID только что вставленной записи
    
    if ($user_id) {
        $_SESSION['user_id'] = $user_id;
        
        echo json_encode([
            'success' => true, 
            'message' => 'Регистрация успешна!'
        ]);
        exit;
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Ошибка при получении ID пользователя'
        ]);
        exit;
    }
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => 'Ошибка при сохранении данных'
    ]);
    exit;
}