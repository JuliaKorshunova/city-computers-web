<?php
header('Content-Type: application/json');

require_once 'db.php';

$json = file_get_contents('php://input'); //Получаем JSON данные из тела запроса
$data = json_decode($json, true);

// Проверяем JSON данные
if (!$data) {  // Если JSON некорректен
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
    exit;
}

$name = trim($data['name'] ?? '');
$price = trim($data['price'] ?? '');
$image_url = trim($data['image_url'] ?? '');
$description = trim($data['description'] ?? '');

// Валидация на сервере
$errors = [];

if (empty($name)) {
    $errors[] = 'Название товара обязательно для заполнения';
} elseif (strlen($name) < 2) {
    $errors[] = 'Название должно содержать минимум 2 символа';
}

if (empty($price) || !is_numeric($price) || floatval($price) <= 0) {
    $errors[] = 'Цена должна быть числом больше 0';
}

if (empty($image_url)) {
    $errors[] = 'Ссылка на изображение обязательна';
}

if (empty($description)) {
    $errors[] = 'Описание товара обязательно для заполнения';
} elseif (strlen($description) < 10) {
    $errors[] = 'Описание должно содержать минимум 10 символов';
}

// Если есть ошибки валидации
if (!empty($errors)) {
    http_response_code(422); // Unprocessable Entity
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]); // Объединяем ошибки через запятую
    exit;
}

try {
    $stmt = mysqli_prepare($conn, "INSERT INTO products (name, price, image_url, description) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sdss", $name, $price, $image_url, $description);
    
    
    if (mysqli_stmt_execute($stmt)) {
        http_response_code(201); // Created
        echo json_encode([
            'success' => true,
            'message' => 'Товар успешно добавлен!'
        ]);
    } else {
        http_response_code(500); // Internal Server Error
        throw new Exception("Ошибка выполнения запроса: " . mysqli_stmt_error($stmt));
    }

} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка при сохранении товара: ' . $e->getMessage()
    ]);
}
?>