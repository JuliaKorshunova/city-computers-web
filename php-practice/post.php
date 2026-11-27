<?php
include "db_config.php";

try {
    $db = getDB();

    // INSERT запрос с позиционными параметрами
    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";

    $stmt = $db->prepare($sql);

    // Выполняем с параметрами
    $result = $stmt->execute([
        "elena",
        "elena@yandex.ru", 
        "qwerty12345"
    ]);

    if ($result) {
        $response = [
            "success" => true,
            "message" => "Пользователь успешно добавлен",
            "inserted_id" => $db->lastInsertId()
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Ошибка при добавлении пользователя"
        ];
    }

    header("Content-Type: application/json");
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>