<?php
include_once "db_config.php";

try {
    $db = getDB();

    // SQL запрос для обновления данных пользователя
    $sql = "UPDATE users SET email = ?, password = ? WHERE username = ?";
    $stmt = $db->prepare($sql);

    // Выполнение запроса с параметрами (ПРАВИЛЬНЫЙ ПОРЯДОК!)
    $result = $stmt->execute([
        "newemail@gmail.com",    // новый email
        "newpassword123",        // новый пароль
        "elena"               // username для поиска пользователя
    ]);

    if ($result && $stmt->rowCount() > 0) {
        $response = [
            "success" => true,
            "message" => "Данные пользователя успешно обновлены"
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Данные не были изменены (пользователь не найден)"
        ];
    }
    
    header("Content-Type: application/json");
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>