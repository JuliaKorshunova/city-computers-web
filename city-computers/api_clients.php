<?php 
require_once 'check_auth.php';
require_once 'header.php';
 ?>
<div class="content-clients">
    <div>
        <div class="section-title">Наши клиенты</div>
    </div>
    <?php
    $url = 'https://fakestoreapi.com/users';
    $data = file_get_contents($url);
    $users = json_decode($data, true);
    if ($users) {
        foreach ($users as $user) {
            echo '<div class="client-card">';
            echo '<div class="client-name">' . $user['name']['firstname'] . ' ' . $user['name']['lastname'] . '</div>';
            echo '<div class="client-info">Email: ' . $user['email'] . '</div>';
            echo '<div class="client-info">Телефон: ' . $user['phone'] . '</div>';
            echo '<div class="client-info">Город: ' . $user['address']['city'] . '</div>';
            echo '<div class="client-info">Улица: ' . $user['address']['street'] . '</div>';
            echo '</div>';
        }
    } else {
        echo '<div>Ошибка загрузки данных</div>';
    }
    ?>
    <?php include 'footer.php'; ?>