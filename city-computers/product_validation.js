document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('productForm');
    const messageContainer = document.getElementById('messageContainer');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        clearErrors();
        clearMessage();

        if (validateForm()) {

            const formData = {
                name: document.getElementById('name').value.trim(),
                price: document.getElementById('price').value.trim(),
                image_url: document.getElementById('image_url').value.trim(),
                description: document.getElementById('description').value.trim()
            };

            sendFormData(formData);
        }
    });

    function validateForm() {
        let isValid = true;

        const name = document.getElementById('name').value.trim();
        if (name === '') {
            showError('nameError', 'Введите название товара');
            isValid = false;
        } else if (name.length < 2) {
            showError('nameError', 'Название должно содержать минимум 2 символа');
            isValid = false;
        }

        const price = document.getElementById('price').value.trim();
        if (price === '') {
            showError('priceError', 'Введите цену товара');
            isValid = false;
        } else if (parseFloat(price) <= 0) {
            showError('priceError', 'Цена должна быть больше 0');
            isValid = false;
        }

        const imageUrl = document.getElementById('image_url').value.trim();
        if (imageUrl === '') {
            showError('imageUrlError', 'Введите ссылку на изображение');
            isValid = false;
        } else if (!isValidImageUrl(imageUrl)) {
            showError('imageUrlError', 'Ссылка должна вести на изображение (jpg, jpeg, png, gif, webp, svg)');
            isValid = false;
        }

        const description = document.getElementById('description').value.trim();
        if (description === '') {
            showError('descriptionError', 'Введите описание товара');
            isValid = false;
        } else if (description.length < 10) {
            showError('descriptionError', 'Описание должно содержать минимум 10 символов');
            isValid = false;
        }

        return isValid;
    }

    function isValidImageUrl(url) {
        const lowerUrl = url.toLowerCase();
        const allowed = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg'];

        return (lowerUrl.startsWith('http://') || lowerUrl.startsWith('https://')) &&
            allowed.some(ext => lowerUrl.endsWith(ext));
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

        fetch('handle_add_product.php', {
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
                return response.json();  //Преобразует из json в джава скрипт объект
            })
            .then(data => { 
                if (data.success) {  
                    showMessage(data.message, 'success');
                    form.reset(); 
                } else { 
                    showMessage(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Ошибка:', error);
                showMessage('Произошла ошибка при добавлении товара', 'error');
            })
            .finally(() => { 
                submitBtn.disabled = false; 
            });
    }
});