<?php
echo "<h3> Лабораторная работа №2. Основы PHP </h3>";

echo "<h4>Задание №1. Создать несколько переменных с разными типами данных. Провести
несколько манипуляций с каждой переменной (математические операции,
вывод и прочее).</h4>";

echo "<h4>Переменные разных типов:</h4>";
$number = 75;
$float = -6.25;
$string_number = "75";
$str1 = "Юля";
$str2 = "Привет, "; 
$str3 = "мир!";
$bool = true;
echo "Целое число: $number<br>";
echo "Дробное число: $float<br>";
echo "Строка: $str1<br>";
echo "Строка: $str2<br>";
echo "Строка: $str3<br>";
echo "Булево значение:$bool <br>";

echo "<h4>Математические операции</h4>";
$res1 = $number + $float;
$res2 = $float - 15;
$res3 = $float * 2;
$res4= $number / 5;
$res5 = $number % 8;
$res6 = $number ** 2;

echo "Сложение: $res1<br>";
echo "Вычитание: $res2<br>";
echo "Умножение: $res3<br>";
echo "Деление: $res4<br>";
echo "Деление по модулю: $res5<br>";
echo "Возведение в степень: $res6<br>";

$number++;
echo "Инкремент: $number<br>";
$number--;
echo "Декремент: $number<br>";

$join = $str2 . $str3; 
echo "Соединение строк: $join<br>";
$join2 = $str1 . " Коршунова"; 
echo "Соединение строк: $join2<br>";

echo "<h4>Задание №2. Создайте массив со случайными числами (не менее 10) и «переберите»
его разными способами (for, foreach, while). Для генерации случайных чисел
используйте встроенные функции.</h4>";

$randomNumbers = [];
for ($i = 0; $i < 12; $i++) {
    $randomNumbers[] = rand(1, 120);
}

echo "<h4>Перебор с помощью FOR:</h4>";
echo "[";
for ($i = 0; $i < count($randomNumbers); $i++) {
    echo "$randomNumbers[$i], ";
}
echo "]";

echo "<h4>Перебор с помощью FOREACH:</h4>";
echo "[";
foreach ($randomNumbers as $key => $value) {
    echo "$value, ";
}
echo "]";

echo "<h4>Перебор с помощью WHILE:</h4>";
echo "[";
$i = 0;
while ($i < count($randomNumbers)) {
    echo "$randomNumbers[$i], ";
    $i++;
}
echo "]";

echo "<h4>Задание №3. Создайте функцию, которая проверяет, имеется ли в массиве (созданном
в шаге 2) переданное ей в качестве аргумента число и возвращает
соответствующее значение true или false.
Если переданного числа в массиве нет, то его необходимо добавить.</h4>";

function isNumberInArray(&$array, $number) {
    if (in_array($number, $array)) {
        return true;
    } else {
        $array[] = $number;
        return false;
    }
}

$testNumber = 10;
$result = isNumberInArray($randomNumbers, $testNumber);

echo "<h4>Массив после проверки числа $testNumber:</h4>";
echo "[";
for ($i = 0; $i < count($randomNumbers); $i++) {
    echo "$randomNumbers[$i], ";
}
echo "] <br><br>";

$result2 = isNumberInArray($randomNumbers, $testNumber);

echo "<h4>Задание №4. Создайте аналог js объекта с помощью ассоциативного массива с
несколькими свойствами (не менее 3-х с разными типами данных, один из
элементов должен быть массивом).</h4>";

$student = [
    "name" => "Юля",       
    "surname" => "Коршунова",
    "age" => 21, 
    "city" => "Нижний Новгород",                                 
    "average_grade" => 4.5,         
    "hobbies" => ["сериалы", "программирование", "спорт", "игры"],   
];

echo "Имя: " . $student["name"] . "<br>";
echo "Фамилия: " . $student["surname"] . "<br>";
echo "Возраст: " . $student["age"] . "<br>";
echo "Город: " . $student["city"] . "<br>";
echo "Средний балл: " . $student["average_grade"] . "<br>";
echo "Хобби: [";
for ($i = 0; $i < count($student["hobbies"]); $i++) {
    echo $student["hobbies"][$i] . ", ";
}
echo "]";

echo "<h4>Задание №5. Напиши функцию, которая возвращает значение свойства по
переданному ключу.</h4>";

function getProperty($array, $key) {
    return array_key_exists($key, $array) ? $array[$key] : "Свойство не найдено";
}

echo "Имя: " . getProperty($student, "name") . "<br>";
echo "Фамилия: " . getProperty($student, "surname") . "<br>";
echo "Возраст: " . getProperty($student, "age") . "<br>";
echo "Город: " . getProperty($student, "city") . "<br>";
echo "Средний балл: " . getProperty($student, "average_grade") . "<br>";
echo "Хобби: [";
$hobbies = getProperty($student, "hobbies");
for ($i = 0; $i < count($hobbies); $i++) {
    echo "$hobbies[$i], " ;
}
echo "] <br>";
echo "Email: " . getProperty($student, "email") . "<br>";
?>