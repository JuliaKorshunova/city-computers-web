<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset='utf-8'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>City Computers - Магазин техники</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_styles.css">
</head>

<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">City Computers</a>
                </div>
                <nav class="navbar">
                    <a class="nav-link" href="index.php">Главная</a>
                    <a class="nav-link" href="catalog.php">Каталог</a>
                    <a class="nav-link" href="contact.php">Контакты</a>
                    <a class="nav-link" href="api_clients.php">Клиенты</a>

                    <?php if ($is_admin): ?>
                        <a class="nav-link" href="orders_admin.php">Админ-панель (Заказы) </a>
                        <a class="nav-link" href="users_admin.php">Админ-панель (Пользователи)</a>
                        <a class="nav-link" href="?logout=true" onclick="return confirm('Вы уверены, что хотите выйти?')">
                        Выйти (<?php echo $_SESSION['user_name'] ?? ' Админ' ?>)
                        </a>
                    <?php elseif ($is_logged_in): ?>
                        <a class="nav-link" href="profile.php">Профиль</a>
                        <a class="nav-link" href="?logout=true" onclick="return confirm('Вы уверены, что хотите выйти?')">
                            Выйти (<?php echo $_SESSION['user_name'] ?? ' Пользователь' ?>)
                        </a>
                    <?php else: ?>
                        <a class="nav-link" href="auth.php">Войти</a>
                        <a class="nav-link" href="registration.php">Регистрация</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>