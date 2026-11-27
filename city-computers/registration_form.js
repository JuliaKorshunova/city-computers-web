document.addEventListener('DOMContentLoaded', function () {
    const registrationForm = document.getElementById('regForm');
    const messageContainer = document.getElementById('messageContainer');
    const submitBtn = document.getElementById('submitBtn');

    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');

    registrationForm.addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();
        clearMessage();

        if (validateForm()) {
            const formData = {
                name: nameInput.value.trim(),
                email: emailInput.value.trim(),
                password: passwordInput.value.trim(),
                confirm_password: confirmPasswordInput.value.trim()
            };

            sendFormData(formData);
        }
    });

    function validateForm() {
        let isValid = true;

        const name = nameInput.value.trim();
        if (name === '') {
            showError('nameError', 'Введите ваше имя');
            isValid = false;
        } else if (name.length < 2) {
            showError('nameError', 'Имя должно содержать минимум 2 символа');
            isValid = false;
        } else if (name.length > 100) {
            showError('nameError', 'Имя не должно превышать 100 символов');
            isValid = false;
        }

        const email = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === '') {
            showError('emailError', 'Введите email адрес');
            isValid = false;
        } else if (!emailRegex.test(email)) {
            showError('emailError', 'Введите корректный email адрес');
            isValid = false;
        } else if (email.length > 100) {
            showError('emailError', 'Email не должен превышать 100 символов');
            isValid = false;
        }

        const password = passwordInput.value.trim();
        const passwordRegex = /^(?=.*[a-zA-Z])(?=.*\d)[\S]{8,}$/;
        if (password === '') {
            showError('passwordError', 'Введите пароль');
            isValid = false;
        } else if (!passwordRegex.test(password)) {
            showError('passwordError', 'Пароль должен содержать минимум 8 символов, одну букву и цифру');
            isValid = false;
        } else if (password.length > 100) {
            showError('passwordError', 'Пароль не должен превышать 100 символов');
            isValid = false;
        }

        const confirmPassword = confirmPasswordInput.value.trim();
        if (confirmPassword === '') {
            showError('confirm_passwordError', 'Подтвердите пароль');
            isValid = false;
        } else if (password !== confirmPassword) {
            showError('confirm_passwordError', 'Пароли не совпадают');
            isValid = false;
        }

        return isValid;
    }

    function showError(elementId, message) {
        const errorElement = document.getElementById(elementId);
        errorElement.textContent = message;
        const inputElement = errorElement.previousElementSibling;
        inputElement.classList.add('error');
    }

    function clearErrors() {
        const errorElements = document.querySelectorAll('.form-error');
        errorElements.forEach(element => {
            element.textContent = '';
        });

        const inputElements = document.querySelectorAll('.form-control');
        inputElements.forEach(element => {
            element.classList.remove('error');
        });
    }

    function clearMessage() {
        messageContainer.innerHTML = '';
        messageContainer.className = '';
    }

    function showMessage(message, type) {
        clearMessage();
        messageContainer.innerHTML = message;
        messageContainer.className = 'message ' + type;
    }

    function sendFormData(formData) {
        submitBtn.disabled = true;
        
        fetch('registration_user.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Ошибка сети');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                setTimeout(() => {
                    window.location.href = 'profile.php';
                }, 1500);
            } else {
                showMessage(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Ошибка:', error);
            showMessage('Ошибка соединения с сервером', 'error');
        })
        .finally(() => {
            submitBtn.disabled = false;
        });
    }
});