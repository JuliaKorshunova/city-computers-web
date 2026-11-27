<?php
require_once 'check_auth.php';

// добавляем проверку на пользователя 
if (!$is_logged_in) {
    header('Location: index.php');
    exit;
}

// Проверка на админа 
if (!$is_admin) {
    header('Location: index.php');
    exit;
}

require_once 'header.php';
?>

<div class="admin-section">
    <div class="form-section">
        <h3>Поиск пользователя по ID</h3>
        <form id="searchUserForm" class="contact-form">
            <div class="form-group">
                <label class="form-label" for="searchUserId">ID пользователя</label>
                <input type="number" class="form-control" id="searchUserId" placeholder="Введите ID пользователя" min="1">
            </div>
            <div class="form-action">
                <button type="submit" class="submit-btn">Найти пользователя</button>
                <button type="button" class="cancel-btn" id="clearSearchBtn">Очистить</button>
            </div>
        </form>
    </div>

    <div class="form-section">
        <h3 id="userFormTitle">Добавить нового пользователя</h3>
        <form id="userForm" class="contact-form">
            <input type="hidden" id="userId">
            <div class="form-group">
                <label class="form-label" for="userEmail">Email</label>
                <input type="email" class="form-control" id="userEmail" maxlength="100" placeholder="Введите email">
                <span class="error-message" id="emailError"></span>
            </div>
            <div class="form-group">
                <label class="form-label" for="userName">Имя</label>
                <input type="text" class="form-control" id="userName" maxlength="100" placeholder="Введите имя">
                <span class="error-message" id="nameError"></span>
            </div>
            <div class="form-group">
                <label class="form-label" for="userPassword">Пароль</label>
                <input type="password" class="form-control" id="userPassword" maxlength="255" placeholder="Введите пароль">
                <span class="error-message" id="passwordError"></span>
            </div>
            <div class="form-group">
                <label class="form-label" for="userRole">Роль</label>
                <select class="form-control" id="userRole">
                    <option value="">Выберите роль</option>
                    <option value="user">Пользователь</option>
                    <option value="admin">Администратор</option>
                    <option value="manager">Менеджер</option>
                </select>
                <span class="error-message" id="roleError"></span>
            </div>
            <div class="form-action">
                <button type="submit" class="submit-btn" id="saveUserBtn">Добавить пользователя</button>
                <button type="button" class="cancel-btn" id="cancelUserBtn" style="display: none;">Отмена</button>
            </div>
        </form>
    </div>
</div>

<div class="users-list">
    <div class="list-header">
        <h3>Список пользователей</h3>
        <div>
            <button class="show-all-btn" onclick="loadUsers()">Показать всех</button>
        </div>
    </div>

    <div class="table-container">
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Имя</th>
                    <th>Роль</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody id="usersBody">
                <tr>
                    <td colspan="5" style="text-align: center;">Загрузка данных...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<div id="userMessage" style="display: none;"></div>

<script src="users_validators_admin.js"></script>
<?php require_once 'footer.php'; ?>