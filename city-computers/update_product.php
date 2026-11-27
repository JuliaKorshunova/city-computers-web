<?php
header('Content-Type: application/json');
require_once 'db.php';

$inputData = file_get_contents('php://input');
$input = json_decode($inputData, true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Некорректные данные в запросе']);
    exit;
}

$id = $input['id'] ?? '';
$name = $input['name'] ?? '';
$price = $input['price'] ?? '';
$image_url = $input['image_url'] ?? '';
$description = $input['description'] ?? '';

$errors = [];

if (empty($id)) {
    $errors[] = 'ID товара обязателен';
}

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

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => implode(', ', $errors)
    ]);
    exit;
}

try {
    $stmt = mysqli_prepare($conn, "UPDATE products SET name = ?, price = ?, image_url = ?, description = ? WHERE id = ?");
    
    mysqli_stmt_bind_param($stmt, "sdssi", $name, $price, $image_url, $description, $id);
    
    mysqli_stmt_execute($stmt);

    // Проверяем, была ли обновлена хотя бы одна строка
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode([
            'success' => true, 
            'message' => 'Товар успешно обновлен!'
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Товар не найден или данные не изменились!'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Ошибка базы данных: '. $e->getMessage()
    ]);
}

?>