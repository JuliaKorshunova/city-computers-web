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
    <div class="section-title">Регистрация</div>
    <div class="product-form-container">
        <form id="regForm" class="product-form">
            <div class="form-group">
                <label for="name">Имя *</label>
                <input type="text" class="form-control" id="name" name="name">
                <span class="form-error" id="nameError"></span>
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" class="form-control" id="email" name="email">
                <span class="form-error" id="emailError"></span>
            </div>
            <div class="form-group">
                <label for="password">Пароль *</label>
                <input type="password" class="form-control" id="password" name="password">
                <span class="form-error" id="passwordError"></span>
            </div>
            <div class="form-group">
                <label for="confirm_password">Подтвердите пароль *</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                <span class="form-error" id="confirm_passwordError"></span>
            </div>
            <div class="form-actions">
                <button type="submit" class="submit-btn" id="submitBtn">Зарегистрироваться</button>
            </div> 
            <p class="form-note">Уже есть аккаунт? <a href="auth.php" class="nav-link_black">Вход</a></p>
            <p class="form-note"><small>* Поля, обязательные для заполнения</small></p>
        </form>
        <div id="messageContainer"></div>
    </div>
</div>
<script src="registration_form.js"></script>
<?php require_once 'footer.php'; ?>


