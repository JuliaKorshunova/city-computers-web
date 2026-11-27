<?php
include_once "db_config.php";

try {
    $db = getDB();

    // SQL запрос для удаления пользователя
    $sql = "DELETE FROM users WHERE username = ?";
    $stmt = $db->prepare($sql);

    // Выполнение запроса с параметром
    $result = $stmt->execute([
        "testUser"  // username пользователя для удаления
    ]);

    if ($result && $stmt->rowCount() > 0) {
        $response = [
            "success" => true,
            "message" => "Пользователь успешно удален",
        ];
    } else {
        $response = [
            "success" => false,
            "message" => "Пользователь не найден или не был удален"
        ];
    }
    
    header("Content-Type: application/json");
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()]);
}
?>