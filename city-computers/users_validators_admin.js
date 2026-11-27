const API_URL = 'api_users.php';
// Состояние
let currentDisplayMode = 'all';
// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Получаем DOM элементы
    const userForm = document.getElementById('userForm');
    const searchForm = document.getElementById('searchUserForm');
    const cancelBtn = document.getElementById('cancelUserBtn');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const refreshBtn = document.getElementById('refreshBtn');
    const saveUserBtn = document.getElementById('saveUserBtn');
    const formTitle = document.getElementById('userFormTitle');
    const userIdInput = document.getElementById('userId');
    const userMessage = document.getElementById('userMessage');
    const usersBody = document.getElementById('usersBody');
    // Обработчики событий
    userForm.addEventListener('submit', handleUserFormSubmit); // Отправка формы пользователя
    searchForm.addEventListener('submit', handleSearchFormSubmit); // Отправка формы поиска
    if (cancelBtn) cancelBtn.addEventListener('click', resetUserForm);
    if (clearSearchBtn) clearSearchBtn.addEventListener('click', clearUserSearch);
    if (refreshBtn) refreshBtn.addEventListener('click', loadUsers);
    // Загружаем пользователей при загрузке страницы
    loadUsers();
});

// Загрузка всех пользователей
async function loadUsers() {
    try {
        showLoading(true);
        
        const response = await fetch(`${API_URL}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            displayUsers(result.data);
            currentDisplayMode = 'all';
        } else {
            showMessage('Ошибка загрузки пользователей: ' + result.message, 'error');
            usersBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Ошибка загрузки данных</td></tr>';
        }
    } catch (error) {
        console.error('Error loading users:', error);
        showMessage('Ошибка загрузки пользователей: ' + error.message, 'error');
        usersBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Ошибка загрузки данных</td></tr>';
    } finally {
        showLoading(false);
    }
}

// Поиск пользователя по ID
async function searchUserById(id) {
    if (!id || isNaN(id) || id <= 0) {
        showMessage('Введите корректный ID пользователя', 'error');
        return;
    }

    try {
        showLoading(true);
        usersBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Поиск пользователя...</td></tr>';

        const response = await fetch(`${API_URL}?id=${id}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            // Если статус 404 (не найдено)
            if (response.status === 404) {
                const result = await response.json();
                showMessage(result.message || 'Пользователь не найден', 'error');
                usersBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Пользователь не найден</td></tr>';
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            displayUsers([result.data]);
            currentDisplayMode = 'single';
            showMessage('Пользователь найден', 'success');
        } else {
            showMessage(result.message || 'Пользователь не найден', 'error');
            usersBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Пользователь не найден</td></tr>';
        }
    } catch (error) {
        console.error('Error searching user:', error);
        showMessage('Ошибка поиска: ' + error.message, 'error');
        usersBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Ошибка поиска</td></tr>';
    } finally {
        showLoading(false);
    }
}

// Добавление нового пользователя
async function addUser(userData) {
    try {
        showLoading(true);

        const response = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(userData)
        });

        const result = await response.json();

        if (!response.ok) {
            // Проверяем, есть ли ошибка о дублировании email
            if (result.message && result.message.toLowerCase().includes('email')) {
                showFieldError('userEmail', 'emailError', 'Пользователь с таким email уже существует');
                showMessage('Пользователь с таким email уже существует', 'error');
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        if (result.success) {
            showMessage('Пользователь успешно добавлен! ID: ' + result.data.id, 'success');
            resetUserForm();
            loadUsers();
        } else {
            const errorMessage = result.errors ? result.errors.join('. ') : result.message;
            showMessage('Ошибка при добавлении: ' + errorMessage, 'error');
        }
    } catch (error) {
        console.error('Error adding user:', error);
        showMessage('Ошибка при добавлении: ' + error.message, 'error');
    } finally {
        showLoading(false);
    }
}

// Обновление пользователя
async function updateUser(id, userData) {
    try {
        showLoading(true);

        const response = await fetch(API_URL, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: parseInt(id),
            })
        });

        const result = await response.json();

        if (!response.ok) {
            // Проверяем, есть ли ошибка о дублировании email
            if (result.message && result.message.toLowerCase().includes('email')) {
                showFieldError('userEmail', 'emailError', 'Пользователь с таким email уже существует');
                showMessage('Пользователь с таким email уже существует', 'error');
                return;
            }
            
            // Если статус 404 (не найдено)
            if (response.status === 404) {
                showMessage(result.message || 'Пользователь не найден', 'error');
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        if (result.success) {
            showMessage(result.message || 'Пользователь успешно обновлен!', 'success');
            resetUserForm();
            loadUsers();
        } else {
            const errorMessage = result.errors ? result.errors.join('. ') : result.message;
            showMessage(errorMessage || 'Ошибка при обновлении', 'error');
        }
    } catch (error) {
        console.error('Error updating user:', error);
        showMessage('Ошибка при обновлении: ' + error.message, 'error');
    } finally {
        showLoading(false);
    }
}

// Удаление пользователя
async function deleteUser(id) {
    if (!confirm("Вы уверены, что хотите удалить этого пользователя? Это действие нельзя отменить.")) {
        return;
    }

    try {
        showLoading(true);

        const response = await fetch(API_URL, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: parseInt(id) })
        });

        if (!response.ok) {
            // Если статус 404 (не найдено)
            if (response.status === 404) {
                const result = await response.json();
                showMessage(result.message || 'Пользователь не найден', 'error');
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            showMessage(result.message || 'Пользователь успешно удален!', 'success');
            if (currentDisplayMode === 'all') {
                loadUsers();
            } else {
                document.getElementById('searchUserId').value = "";
                loadUsers();
            }
        } else {
            showMessage(result.message || 'Ошибка при удалении', 'error');
        }
    } catch (error) {
        console.error('Error deleting user:', error);
        showMessage('Ошибка при удалении: ' + error.message, 'error');
    } finally {
        showLoading(false);
    }
}

// Валидация формы пользователя
function validateUserForm() {
    const email = document.getElementById('userEmail').value.trim();
    const name = document.getElementById('userName').value.trim();
    const password = document.getElementById('userPassword').value.trim();
    const role = document.getElementById('userRole').value;
    const userId = userIdInput.value;
    const isEditMode = userId !== '';

    clearErrorMessages();
    let isValid = true;

    // Валидация email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === '') {
        showFieldError('userEmail', 'emailError', 'Введите email адрес');
        isValid = false;
    } else if (email.length > 100) {
        showFieldError('userEmail', 'emailError', 'Email не должен превышать 100 символов');
        isValid = false;
    } else if (!emailRegex.test(email)) {
        showFieldError('userEmail', 'emailError', 'Введите корректный email адрес');
        isValid = false;
    }

    // Валидация имени
    if (name === '') {
        showFieldError('userName', 'nameError', 'Введите имя');
        isValid = false;
    } else if (name.length < 2) {
        showFieldError('userName', 'nameError', 'Имя слишком короткое (минимум 2 символа)');
        isValid = false;
    } else if (name.length > 100) {
        showFieldError('userName', 'nameError', 'Имя слишком длинное (максимум 100 символов)');
        isValid = false;
    }

    // Валидация пароля
    if (!isEditMode) {
        // Для нового пользователя пароль обязателен
        const passwordRegex = /^(?=.*[a-zA-Z])(?=.*\d)[\S]{8,}$/;
        if (password === '') {
            showFieldError('userPassword', 'passwordError', 'Введите пароль');
            isValid = false;
        } else if (password.length > 255) {
            showFieldError('userPassword', 'passwordError', 'Пароль не должен превышать 255 символов');
            isValid = false;
        } else if (!passwordRegex.test(password)) {
            showFieldError('userPassword', 'passwordError', 'Пароль должен содержать минимум 8 символов, одну букву и цифру');
            isValid = false;
        }
    } else if (password && password.length > 0) {
        // Для редактирования - если пароль введен, проверяем его
        const passwordRegex = /^(?=.*[a-zA-Z])(?=.*\d)[\S]{8,}$/;
        if (password.length > 255) {
            showFieldError('userPassword', 'passwordError', 'Пароль не должен превышать 255 символов');
            isValid = false;
        } else if (!passwordRegex.test(password)) {
            showFieldError('userPassword', 'passwordError', 'Пароль должен содержать минимум 8 символов, одну букву и цифру');
            isValid = false;
        }
    }

    // Валидация роли
    if (role === '') {
        showFieldError('userRole', 'roleError', 'Выберите роль');
        isValid = false;
    } else {
        const allowedRoles = ['user', 'admin', 'manager'];
        if (!allowedRoles.includes(role)) {
            showFieldError('userRole', 'roleError', 'Роль должна быть одной из: user, admin, manager');
            isValid = false;
        }
    }

    return isValid;
}

// Показать ошибку поля
function showFieldError(inputId, errorId, message) {
    const inputElement = document.getElementById(inputId);
    const errorElement = document.getElementById(errorId);
    
    if (inputElement && errorElement) {
        // Добавляем класс error к полю ввода
        inputElement.classList.add('error');
        
        // Показываем сообщение об ошибке
        errorElement.textContent = message;
        errorElement.classList.add('show');
    }
}

// Очистить все сообщения об ошибках
function clearErrorMessages() {
    // Убираем класс error у полей ввода
    const inputElements = document.querySelectorAll('.form-control');
    inputElements.forEach(element => {
        element.classList.remove('error');
    });

    // Скрываем сообщения об ошибках
    const errorElements = document.querySelectorAll('.error-message');
    errorElements.forEach(element => {
        element.textContent = '';
        element.classList.remove('show');
    });
}

// Отображение пользователей в таблице
function displayUsers(users) {
    if (!users || users.length === 0) {
        usersBody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Нет пользователей</td></tr>';
        return;
    }

    let html = '';
    
    users.forEach(user => {
        let roleClass = '';
        let roleText = '';
        
        switch(user.role) {
            case 'admin':
                roleClass = 'role-admin';
                roleText = 'Админ';
                break;
            case 'manager':
                roleClass = 'role-manager';
                roleText = 'Менеджер';
                break;
            default:
                roleClass = 'role-user';
                roleText = 'Пользователь';
        }
        
        html += `
            <tr>
                <td>${user.id}</td>
                <td>${user.email}</td>
                <td>${user.name}</td>
                <td><span class="role-badge ${roleClass}">${roleText}</span></td>
                <td>
                    <div class="actions-cell">
                        <button class="action-btn edit-btn" onclick="editUser(${user.id})">Изменить</button>
                        <button class="action-btn delete-btn" onclick="deleteUser(${user.id})">Удалить</button>
                    </div>
                </td>
            </tr>`;
    });
    
    usersBody.innerHTML = html;
}

// Редактирование пользователя
async function editUser(id) {
    try {
        showLoading(true);

        const response = await fetch(`${API_URL}?id=${id}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            // Если статус 404 (не найдено)
            if (response.status === 404) {
                const result = await response.json();
                showMessage(result.message || 'Пользователь не найден', 'error');
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            const user = result.data;
            
            userIdInput.value = user.id;
            document.getElementById('userEmail').value = user.email;
            document.getElementById('userName').value = user.name;
            document.getElementById('userRole').value = user.role;
            
            // Пароль не заполняем для безопасности
            document.getElementById('userPassword').value = '';
            document.getElementById('userPassword').required = false;
            
            formTitle.textContent = 'Редактировать пользователя';
            saveUserBtn.textContent = 'Сохранить изменения';
            cancelBtn.style.display = 'block';
            
            showMessage('Заполните форму для редактирования', 'success');
        } else {
            showMessage(result.message || 'Пользователь не найден', 'error');
        }
    } catch (error) {
        console.error('Error loading user:', error);
        showMessage('Ошибка загрузки пользователя: ' + error.message, 'error');
    } finally {
        showLoading(false);
    }
}

// Сброс формы пользователя
function resetUserForm() {
    userForm.reset();
    userIdInput.value = '';
    document.getElementById('userPassword').required = true;
    document.querySelector('.password-hint').textContent = 'Минимум 8 символов, буквы и цифры';
    formTitle.textContent = 'Добавить нового пользователя';
    saveUserBtn.textContent = 'Добавить пользователя';
    cancelBtn.style.display = 'none';
    clearErrorMessages();
}

// Очистка поиска
function clearUserSearch() {
    document.getElementById('searchUserId').value = '';
    loadUsers();
}

// Показать/скрыть индикатор загрузки
function showLoading(isLoading) {
    const buttons = document.querySelectorAll('button');
    buttons.forEach(button => {
        if (isLoading) {
            button.disabled = true;
        } else {
            button.disabled = false;
        }
    });
}

// Показать сообщение
function showMessage(text, type) {
    if (userMessage) {
        userMessage.textContent = text;
        userMessage.className = type;
        userMessage.style.display = 'block';
        
        setTimeout(() => {
            userMessage.style.display = 'none';
        }, 5000);
    } else {
        alert(text);
    }
}

// Обработка отправки формы пользователя
async function handleUserFormSubmit(event) {
    event.preventDefault();
    
    if (!validateUserForm()) {
        showMessage('Исправьте ошибки в форме перед отправкой', 'error');
        return;
    }

    const userData = {
        email: document.getElementById('userEmail').value.trim(),
        name: document.getElementById('userName').value.trim(),
        password: document.getElementById('userPassword').value.trim(),
        role: document.getElementById('userRole').value
    };

    const userId = userIdInput.value;

    if (userId) {
        // Редактирование существующего пользователя
        await updateUser(userId, userData);
    } else {
        // Добавление нового пользователя
        await addUser(userData);
    }
}

// Обработка поиска пользователя
async function handleSearchFormSubmit(event) {
    event.preventDefault();
    
    const searchId = document.getElementById('searchUserId').value.trim();
    
    if (!searchId) {
        showMessage('Введите ID пользователя для поиска', 'error');
        return;
    }

    await searchUserById(searchId);
}