<?php
require_once 'check_auth.php';

// добавляем проверку на пользователя 
if ($is_logged_in) {
    header('Location: profile.php');
    exit;
}

require_once 'header.php';

?>

<div class="container">
    <div class="section-title">Вход в систему</div>
    <div class="product-form-container">
        <form id="authForm" class="product-form">
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control">
                <span class="form-error" id="emailError"></span>
            </div>
            <div class="form-group">
                <label for="password">Пароль *</label>
                <input type="password" id="password" name="password" class="form-control">
                <span class="form-error" id="passwordError"></span>
            </div>
            <div class="form-actions">
                <button type="submit" class="submit-btn" id="submitBtn">Вход</button>
            </div>
            <p class="form-note">Еще нет аккаунта? <a href="registration.php" class="nav-link_black">Регистрация</a></p>
        </form>
        <div id="messageContainer"></div>
    </div>
</div>
<script src="auth_form.js"></script>
<?php require_once 'footer.php'; ?>