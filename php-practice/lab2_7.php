<?php
header('Content-Type: application/json');

$series = [
    [
        "title" => "Ледянящие душу приключения Сабрины", 
        "year" => 2018, 
        "genre" => "ужасы", 
        "seasons" => 4,
        "rating" => 7.5
    ],
    [
        "title" => "Дневники вампира", 
        "year" => 2009, 
        "genre" => "фэнтези", 
        "seasons" => 8,
        "rating" => 7.7
    ],
    [
        "title" => "Очень странные дела", 
        "year" => 2016, 
        "genre" => "фантастика", 
        "seasons" => 4,
        "rating" => 8.7
    ]
];

// Если нет GET параметров
if (empty($_GET)) {
    echo json_encode($series, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} 
// Если есть параметры
else {
    $filtered_series = [];
    
    foreach ($series as $serial) {
         // Предполагаем, что сериал подходит
        $match = true;

        // Проверяем каждый параметр поиска
        foreach ($_GET as $key => $value) {
            if ($value !== "" && $serial[$key] != $value) {
                $match = false;
                // Остальные параметры не проверяем
                break; 
            }
        }
        
         // Если все проверки пройдены - добавляем в результаты
        if ($match) {
            $filtered_series[] = $serial;
        }
    }
    
    echo json_encode($filtered_series, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>