<?php
include "db_config.php";

// Функция для изменения данных перед выводом
function transformData($data) {
    // Создание пустого массива для хранения преобразованных данных
    $result = [];
    
    foreach ($data as $row) {      
        $transformed = [
            "Код" => $row["id"],
            "Логин" => $row["username"],
            "Почта" => $row["email"],
            "Пароль" => $row["password"],
        ];
        // Добавляет преобразованного пользователя в массив
        $result[] = $transformed;
    }
    
    return $result;
}

try {
    $db = getDB();

    // SQL-запрос
    $sql = "SELECT * FROM users WHERE 1=1";
    // Пустой массив для параметров запроса
    $params = [];
    
    // Проверяет что параметр id в URL не пустой
    if (!empty($_GET["id"])) {
        $sql .= " AND id = ?";
        //Добавляет значение в массив параметров
        $params[] = $_GET["id"];
    }
    
    if (!empty($_GET["username"])) {
        $sql .= " AND username = ?";  // Ищем точное совпадение
        $params[] = $_GET["username"]; 
    }
    
    if (!empty($_GET["email"])) {
        $sql .= " AND email = ?";     
        $params[] = $_GET["email"];   
    }
    
    
    if (!empty($_GET["password"])) {
        $sql .= " AND password = ?";  
        $params[] = $_GET["password"]; 
    }

    // Выполняем запрос
    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    // Получаем данные
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Преобразуем данные
    $transformedData = transformData($data);

    header("Content-Type: application/json");
    // Выводим JSON
    echo json_encode($transformedData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch(PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>