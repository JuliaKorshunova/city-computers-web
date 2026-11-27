<?php
$host = 'localhost';
$username = 'YOUR_DB_USER';
$password = 'YOUR_DB_PASSWORD';
$dbname = 'store';

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $dbname
);

if (!$conn) {
    die('Ошибка подключения к базе данных');
}
?>
