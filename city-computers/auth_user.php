<?php
header('Content-Type: application/json');
session_start();

require_once 'db.php';

$json = file_get_contents('php://input'); // Получаем JSON данные из тела запроса
$data = json_decode($json, true);

if (!$data) {  // Если JSON некорректен
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
    exit;
}

$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

$errors = [];

if (empty($email)) {
    $errors[] = 'Email обязателен для заполнения';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Введите корректный email адрес';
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

if (!empty($errors)) {
    http_response_code(422); // Unprocessable Entity
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}


// Ищем пользователя в БД по email
$query = "SELECT id, name, email, password, role FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $query);

// проверяем есть ли пользователь с таким email
if(mysqli_num_rows($result) != 1) {
    echo json_encode(['success' => false, 'message' => 'Пользователь не найден']);
    exit;
}

// получение данных в виде ассоциативного массива
$user = mysqli_fetch_assoc($result);

// проверяем пароль с помощью password_verify 
if(!password_verify($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Неправильный пароль']);
    exit;
}

//записываем в сессию id пользователя 
$_SESSION['user_id'] = $user['id'];

echo json_encode([
    'success' => true, 
    'message' => 'Авторизация успешна'
]);
?>