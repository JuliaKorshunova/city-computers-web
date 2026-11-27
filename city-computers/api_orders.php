<?php

// Устанавливаем заголовок JSON 
header('Content-Type: application/json; charset=utf-8');

// Подключаем проверку авторизации
require_once 'check_auth.php'; 

// Проверка авторизации и прав администратора
if (!$is_logged_in) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Требуется авторизация. Пожалуйста, войдите в систему.'
    ]);
    exit;
}

if (!$is_admin) { 
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Недостаточно прав. Доступ к управлению заказами имеют только администраторы.'
    ]);
    exit;
}

// Подключение к базе данных
require_once 'db.php';

// Функция валидации данных заказа
function validateOrderData($data, $checkId = false)
{
    $errors = [];

    // Проверка ID для операций изменения/удаления
    if ($checkId) {
        if (!isset($data['id']) || !is_numeric($data['id']) || $data['id'] <= 0) {
            $errors[] = 'Неверный идентификатор заказа';
        }
    }

    // Проверка user_id (для добавления обязательно, для обновления - если передано)
    if ($checkId === false) { // Для добавления
        if (!isset($data['user_id']) || !is_numeric($data['user_id']) || $data['user_id'] <= 0) {
            $errors[] = 'Неверный идентификатор пользователя';
        }
    } elseif (isset($data['user_id'])) { // Для обновления, если передано
        if (!is_numeric($data['user_id']) || $data['user_id'] <= 0) {
            $errors[] = 'Неверный идентификатор пользователя';
        }
    }

    // Проверка product_id (для добавления обязательно, для обновления - если передано)
    if ($checkId === false) {
        if (!isset($data['product_id']) || !is_numeric($data['product_id']) || $data['product_id'] <= 0) {
            $errors[] = 'Неверный идентификатор товара';
        }
    } elseif (isset($data['product_id'])) {
        if (!is_numeric($data['product_id']) || $data['product_id'] <= 0) {
            $errors[] = 'Неверный идентификатор товара';
        }
    }

    // Проверка quantity (для добавления обязательно, для обновления - если передано)
    if ($checkId === false) {
        if (!isset($data['quantity']) || !is_numeric($data['quantity']) || $data['quantity'] <= 0) {
            $errors[] = 'Количество должно быть положительным числом';
        } elseif ($data['quantity'] > 999) {
            $errors[] = 'Слишком большое количество (максимум 999)';
        }
    } elseif (isset($data['quantity'])) {
        if (!is_numeric($data['quantity']) || $data['quantity'] <= 0) {
            $errors[] = 'Количество должно быть положительным числом';
        } elseif ($data['quantity'] > 999) {
            $errors[] = 'Слишком большое количество (максимум 999)';
        }
    }

    // Проверка total_price (для добавления обязательно, для обновления - если передано)
    if ($checkId === false) {
        if (!isset($data['total_price']) || !is_numeric($data['total_price']) || $data['total_price'] < 0) {
            $errors[] = 'Общая цена должна быть положительным числом';
        } elseif ($data['total_price'] > 99999999.99) {
            $errors[] = 'Слишком большая сумма (максимум 99,999,999.99)';
        }
    } elseif (isset($data['total_price'])) {
        if (!is_numeric($data['total_price']) || $data['total_price'] < 0) {
            $errors[] = 'Общая цена должна быть положительным числом';
        } elseif ($data['total_price'] > 99999999.99) {
            $errors[] = 'Слишком большая сумма (максимум 99,999,999.99)';
        }
    }

    // Проверка status (если передано)
    if (isset($data['status'])) {
        $status = trim($data['status']);
        $allowedStatuses = ['new', 'processing', 'completed', 'cancelled']; 

        if ($status !== '' && !in_array($status, $allowedStatuses)) {
            $errors[] = 'Статус должен быть одним из: new, processing, completed, cancelled';
        }
    }

    return $errors;
}

// Обработка GET запроса - получение заказов
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // GET: Получение конкретного заказа по ID
    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $id = $_GET['id'];
        
        $query = "SELECT * FROM orders WHERE id = $id";
        $result = mysqli_query($conn, $query);
        
        if (!$result) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Не удалось получить информацию о заказе: ' . mysqli_error($conn)
            ]);
            exit;
        }
        
        if (mysqli_num_rows($result) > 0) {
            $order = mysqli_fetch_assoc($result);
            echo json_encode([
                'success' => true,
                'data' => $order
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => "Заказ с ID $id не найден"
            ]);
        }
    }
    // GET: Получение всех заказов
    else {
        $query = "SELECT * FROM orders ORDER BY id DESC";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Не удалось получить список заказов: ' . mysqli_error($conn)
            ]);
            exit;
        }

        $orders = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }

        echo json_encode([
            'success' => true,
            'data' => $orders,
            'count' => count($orders)
        ]);
    }
}
// POST: Добавить заказ
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
        exit;
    }

    // Валидация данных
    $errors = validateOrderData($data, false);

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'errors' => $errors
        ]);
        exit;
    }

    // Получение данных
    $user_id = trim($data['user_id']);
    $product_id = trim($data['product_id']);
    $quantity = trim($data['quantity']);
    $total_price = floatval($data['total_price']);
    
    // Определение статуса заказа
    if (!empty($data['status'])) {
        $status = trim($data['status']);
    } else {
        $status = 'new';
    }

    // Проверяем существование пользователя
    $checkUser = mysqli_query($conn, "SELECT id FROM users WHERE id = $user_id");
    if (!$checkUser || mysqli_num_rows($checkUser) === 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Пользователь не существует'
        ]);
        exit;
    }

    // Проверяем существование товара
    $checkProduct = mysqli_query($conn, "SELECT id FROM products WHERE id = $product_id");
    if (!$checkProduct || mysqli_num_rows($checkProduct) === 0) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Товар не существует'
        ]);
        exit;
    }

    // Используем подготовленные значения для безопасности
    $query = "INSERT INTO orders (user_id, product_id, quantity, total_price, status) 
              VALUES ($user_id, $product_id, $quantity, $total_price, '$status')";
    
    $result = mysqli_query($conn, $query);

    if ($result) {
        $newId = mysqli_insert_id($conn);
        echo json_encode([
            'success' => true,
            'message' => 'Заказ успешно создан',
            'data' => [
                'id' => $newId,
                'user_id' => $user_id,
                'product_id' => $product_id,
                'quantity' => $quantity,
                'total_price' => $total_price,
                'status' => $status
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Ошибка создания заказа: ' . mysqli_error($conn)
        ]);
    }
}
// Обработка PUT запроса - обновление заказа
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
        exit;
    }

    // Валидация данных (с проверкой ID)
    $errors = validateOrderData($data, true);

    // Если есть ошибки - возвращаем их
    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'errors' => $errors
        ]);
        exit;
    }

    $id = $data['id'];

    // Проверка существования заказа с таким ID
    $checkQuery = "SELECT id FROM orders WHERE id = $id";
    $checkResult = mysqli_query($conn, $checkQuery);
    if (!$checkResult || mysqli_num_rows($checkResult) === 0) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => "Заказ с ID $id не найден"
        ]);
        exit;
    }

    // Собирает массив только из переданных полей
    $updates = [];
    
    // Проверяем существование пользователя, если обновляем user_id
    if (isset($data['user_id'])) {
        $user_id = trim($data['user_id']);
        $checkUser = mysqli_query($conn, "SELECT id FROM users WHERE id = $user_id");
        if (!$checkUser || mysqli_num_rows($checkUser) === 0) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Пользователь не существует'
            ]);
            exit;
        }
        $updates[] = "user_id = $user_id";
    }

    // Проверяем существование товара, если обновляем product_id
    if (isset($data['product_id'])) {
        $product_id = trim($data['product_id']);
        $checkProduct = mysqli_query($conn, "SELECT id FROM products WHERE id = $product_id");
        if (!$checkProduct || mysqli_num_rows($checkProduct) === 0) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Товар не существует'
            ]);
            exit;
        }
        $updates[] = "product_id = $product_id";
    }

    if (isset($data['quantity'])) {
        $quantity = trim($data['quantity']);
        $updates[] = "quantity = $quantity";
    }

    if (isset($data['total_price'])) {
        $total_price = floatval($data['total_price']);
        $updates[] = "total_price = $total_price";
    }

    if (isset($data['status'])) {
        $status = trim($data['status']);
        $updates[] = "status = '$status'";
    }

    if (empty($updates)) {
        echo json_encode([
            'success' => false,
            'message' => 'Не указаны данные для обновления'
        ]);
        exit;
    }

    $update_string = implode(', ', $updates);
    $query = "UPDATE orders SET $update_string WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo json_encode([
            'success' => true,
            'message' => 'Заказ успешно обновлен',
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Ошибка обновления заказа: ' . mysqli_error($conn)
        ]);
    }
}
// Обработка DELETE запроса - удаление заказа
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
        exit;
    }

    // Проверяем ID через функцию валидации
    $errors = validateOrderData($data, true);

    if (!empty($errors)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }

    $id = $data['id'];

    // Проверка существования заказа
    $checkQuery = "SELECT id FROM orders WHERE id = $id";
    $checkResult = mysqli_query($conn, $checkQuery);
    if (!$checkResult || mysqli_num_rows($checkResult) === 0) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => "Заказ с ID $id не найден"
        ]);
        exit;
    }

    $query = "DELETE FROM orders WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo json_encode([
            'success' => true,
            'message' => "Заказ с ID $id успешно удален"
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Не удалось удалить заказ: ' . mysqli_error($conn)
        ]);
    }
}
// Если метод не поддерживается
else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Метод не поддерживается'
    ]);
}
?>