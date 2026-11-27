<?php
// check_auth.php - проверка авторизации
session_start();

// Обработка выхода
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    $_SESSION = array();
    session_destroy();
    header("Location: index.php");
    exit;
}

// Определение переменных
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['user_id']) && $_SESSION['user_id'] == 17;
?>