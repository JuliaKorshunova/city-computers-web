<?php
$student = [
    "name" => "Юля",       
    "surname" => "Коршунова",
    "age" => 21, 
    "city" => "Нижний Новгород",                      
    "is_student" => true,            
    "average_grade" => 4.5,         
    "hobbies" => ["сериалы", "программирование", "спорт", "игры"],   
];
header('Content-Type: application/json');
echo json_encode($student, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>