<?php

// Подключаем проверку авторизации
require_once 'check_auth.php';

header('Content-Type: application/json');

// Проверка авторизации и прав администратора
if (!$is_logged_in) {
    http_response_code(401); //код Не авторизован
    echo json_encode([
        'success' => false,
        'message' => 'Требуется авторизация. Пожалуйста, войдите в систему.'
    ]);
    exit;
}

if (!$is_admin) {
    http_response_code(403);//код Доступ запрещен
    echo json_encode([
        'success' => false,
        'message' => 'Недостаточно прав. Доступ к управлению пользователями имеют только администраторы.'
    ]);
    exit;
}

// Подключение к базе данных
require_once 'db.php';

// Функция валидации данных пользователя
function validateUserData($data, $checkId = false)
{
    $errors = [];

    // Проверка ID для операций изменения/удаления
    if ($checkId) {
        if (!isset($data['id']) || !is_numeric($data['id']) || $data['id'] <= 0) {
            $errors[] = 'Неверный идентификатор пользователя';
        }
    }

    // Проверка имени
    if (isset($data['name'])) {
        $name = trim($data['name']);
        if ($name === '') {
            $errors[] = 'Имя не может быть пустым';
        } elseif (strlen($name) > 100) {
            $errors[] = 'Имя слишком длинное (максимум 100 символов)';
        } elseif (strlen($name) < 2) {
            $errors[] = 'Имя слишком короткое (минимум 2 символа)';
        }
    } elseif ($checkId === false) {
        $errors[] = 'Введите имя';
    }

    // Проверка email
    if (isset($data['email'])) {
        $email = trim($data['email']);
        if ($email === '') {
            $errors[] = 'Email не может быть пустым';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Введите корректный email адрес';
        } elseif (strlen($email) > 100) {
            $errors[] = 'Email слишком длинный (максимум 100 символов)';
        }
    } elseif ($checkId === false) {
        $errors[] = 'Введите email';
    }

    // Проверка пароля (не проверяем при обновлении, если не передан)
    if (isset($data['password'])) {
        $password = trim($data['password']);
        if ($password === '') {
            if ($checkId === false) {
                $errors[] = 'Пароль не может быть пустым';
            }
        } else {
            if (strlen($password) < 8) {
                $errors[] = 'Пароль слишком короткий (минимум 8 символов)';
            } elseif (strlen($password) > 255) {
                $errors[] = 'Пароль слишком длинный (максимум 255 символов)';
            } elseif (!preg_match('/[a-zA-Z]/', $password) || !preg_match('/\d/', $password)) {
                $errors[] = 'Пароль должен содержать хотя бы одну букву и одну цифру';
            }
        }
    } elseif ($checkId === false) {
        $errors[] = 'Введите пароль';
    }

    // Проверка роли
    if (isset($data['role'])) {
        $role = trim($data['role']);
        $allowedRoles = ['user', 'admin', 'manager'];

        if ($role !== '' && !in_array($role, $allowedRoles)) {
            $errors[] = 'Роль должна быть одной из: user, admin, manager';
        }
    }

    return $errors;
}

// Обработка GET запроса - получение пользователей
if ($_SERVER['REQUEST_METHOD'] === 'GET') {   //проверяем, что пришел GET запрос
    // GET:Получение всех пользователей
    if (empty($_GET['id'])) {
        $query = "SELECT id, email, name, role FROM users ORDER BY id";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Не удалось получить список пользователей'
            ]);
            exit;
        }

        $users = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }

        echo json_encode([
            'success' => true,
            'data' => $users,
            'count' => count($users)
        ]);
    }
    // GET:Получение конкретного пользователя по ID
    elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
        $id = $_GET['id'];

        // Создаем массив данных для валидации
        $data = ['id' => $id];

        // Используем функцию валидации с проверкой ID
        $errors = validateUserData($data, true);

        if (!empty($errors)) {
            echo json_encode([
                'success' => false,
                'message' => 'Неверный ID пользователя',
                'errors' => $errors
            ]);
            exit;
        }

        $query = "SELECT id, email, name, role FROM users WHERE id = $id";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Не удалось получить информацию о пользователе'
            ]);
            exit;
        }

        if (mysqli_num_rows($result) > 0) { //подсчитывает количество строк в результате
            $user = mysqli_fetch_assoc($result);
            echo json_encode([
                'success' => true,
                'data' => $user
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => "Пользователь с ID $id не найден"
            ]);
        }
    }
}
// POST: Добавить пользователя
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
        exit;
    }

    // Валидация данных
    $errors = validateUserData($data, false);

    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'errors' => $errors
        ]);
        exit;
    }

    // Получение данных
    $name = trim($data['name']);
    $email = trim($data['email']);
    $password = password_hash(trim($data['password']), PASSWORD_DEFAULT);
    
    // Определение роли пользователя
    if (!empty($data['role'])) {
        $role = trim($data['role']); // Берем роль из данных
    } else {
        $role = 'user'; // Если роль не указана, ставим по умолчанию 'user'
    }

    // Проверка на существующий email
    $checkEmailQuery = "SELECT id FROM users WHERE email = '$email'";
    $checkEmailResult = mysqli_query($conn, $checkEmailQuery);
    
    if (mysqli_num_rows($checkEmailResult) > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Пользователь с таким email уже существует'
        ]);
        exit;
    }

    $query = "INSERT INTO users (email, password, name, role) VALUES ('$email', '$password', '$name', '$role')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $newId = mysqli_insert_id($conn); // получает ID новой записи
        echo json_encode([
            'success' => true,
            'message' => 'Пользователь создан',
            'data' => [
                'id' => $newId,
                'email' => $email,
                'name' => $name,
                'role' => $role
            ]
        ]);
    } else {
        // Проверка на ошибку дублирования email в MySQL
        if (mysqli_errno($conn) == 1062) { // Код ошибки дублирования уникального ключа в MySQL
            echo json_encode([
                'success' => false,
                'message' => 'Пользователь с таким email уже существует'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Ошибка обновления в базе данных'
            ]);
        }
    }
}

// Обработка PUT запроса - обновление пользователя
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
        exit;
    }

    // Валидация данных (с проверкой ID)
    $errors = validateUserData($data, true);

    // Если есть ошибки - возвращаем их
    if (!empty($errors)) {
        echo json_encode([
            'success' => false,
            'errors' => $errors
        ]);
        exit;
    }

    $id = $data['id'];

    // Проверка существования пользователя с таким ID
    $checkQuery = "SELECT id FROM users WHERE id = $id";
    $checkResult = mysqli_query($conn, $checkQuery);
    if (mysqli_num_rows($checkResult) === 0) {
        echo json_encode([
            'success' => false,
            'message' => "Пользователь с ID $id не найден"
        ]);
        exit;
    }

    // Проверка на существующий email у другого пользователя
    if (isset($data['email'])) {
        $email = trim($data['email']);
        $checkEmailQuery = "SELECT id FROM users WHERE email = '$email' AND id != $id";
        $checkEmailResult = mysqli_query($conn, $checkEmailQuery);
        
        if (mysqli_num_rows($checkEmailResult) > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Пользователь с таким email уже существует'
            ]);
            exit;
        }
    }

    // Собирает массив только из переданных полей
    $updates = [];

    if (isset($data['email'])) {
        $email = trim($data['email']);
        //Добавляет строку "email = 'user@example.com'" в массив $updates
        $updates[] = "email = '$email'";
    }

    if (isset($data['password'])) {
        $password = password_hash(trim($data['password']), PASSWORD_DEFAULT);
        $updates[] = "password = '$password'";
    }

    if (isset($data['name'])) {
        $name = trim($data['name']);
        $updates[] = "name = '$name'";
    }

    if (isset($data['role'])) {
        $role = trim($data['role']);
        $updates[] = "role = '$role'";
    }

    if (empty($updates)) {
        echo json_encode([
            'success' => false,
            'message' => 'Не указаны данные для обновления'
        ]);
        exit;
    }

    $update_string = implode(', ', $updates); //объединяем все части в одну строку
    $query = "UPDATE users SET $update_string WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo json_encode([
            'success' => true,
            'message' => 'Пользователь успешно обновлен',
        ]);
    } else {
        // Проверка на ошибку дублирования email в MySQL
        if (mysqli_errno($conn) == 1062) { // Код ошибки дублирования уникального ключа в MySQL
            echo json_encode([
                'success' => false,
                'message' => 'Пользователь с таким email уже существует'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Ошибка обновления в базе данных'
            ]);
        }
    }
}
// Обработка DELETE запроса - удаление пользователя
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!$data) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Неверный формат данных']);
        exit;
    }

    // Проверяем ID через функцию валидации
    $errors = validateUserData($data, true);

    if (!empty($errors)) {
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }

    $id = $data['id'];

    // Проверка существования пользователя
    $checkQuery = "SELECT id FROM users WHERE id = $id";
    $checkResult = mysqli_query($conn, $checkQuery);
    if (mysqli_num_rows($checkResult) === 0) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => "Пользователь с ID $id не найден"
        ]);
        exit;
    }

    // Проверка, что не удаляем себя
    if ($id == $_SESSION['user_id']) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'Вы не можете удалить свой собственный аккаунт'
        ]);
        exit;
    }

    $query = "DELETE FROM users WHERE id = $id";

    if (mysqli_query($conn, $query)) {
        echo json_encode([
            'success' => true,
            'message' => "Пользователь с ID $id успешно удален"
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Не удалось удалить пользователя'
        ]);
    }
}
?>