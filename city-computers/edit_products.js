document.addEventListener('DOMContentLoaded', function() {
    // Находим все формы
    const forms = document.querySelectorAll('.edit-product-form');
    
    // Вешаем обработчик на каждую форму
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); 
            updateProduct(this); // this = текущая форма
        });
    });
});

function updateProduct(form) {
    const productId = form.getAttribute('data-product-id');
    const submitBtn = form.querySelector('.submit-btn');

    const formData = {
        id: productId,
        name: form.querySelector('[name="name"]').value.trim(),
        price: parseFloat(form.querySelector('[name="price"]').value),
        image_url: form.querySelector('[name="image_url"]').value.trim(),
        description: form.querySelector('[name="description"]').value.trim()
    };
    
    const errors = [];
    
    if (!formData.name || formData.name.length < 2) {
        errors.push('Название должно содержать минимум 2 символа');
    }
    
    if (!formData.price || formData.price <= 0) {
        errors.push('Цена должна быть больше 0');
    }
    
    if (!formData.image_url) {
        errors.push('Введите ссылку на изображение');
    } else if (!isValidImageUrl(formData.image_url)) {
        errors.push('Неверный формат ссылки на изображение');
    }
    
    if (!formData.description || formData.description.length < 10) {
        errors.push('Описание должно содержать минимум 10 символов');
    }
    
    // Если есть ошибки - показываем вверху и останавливаем
    if (errors.length > 0) {
        showMessage(errors.join(', '), 'error');
        return;
    }
    
    submitBtn.disabled = true;
    
    fetch('update_product.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
        } else {
            showMessage(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Ошибка:', error);
        showMessage('Произошла ошибка при обновлении товара', 'error');
    })
    .finally(() => {
        submitBtn.disabled = false;
    });
}

function isValidImageUrl(url) {
    if (!url) return false;
    const lowerUrl = url.toLowerCase();
    const allowed = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg'];
    
    return (lowerUrl.startsWith('http://') || lowerUrl.startsWith('https://')) &&
           allowed.some(ext => lowerUrl.endsWith(ext));
}

function showMessage(message, type) {
    const messageContainer = document.getElementById('messageContainer');
    messageContainer.innerHTML = `<div class="message ${type}">${message}</div>`;
    
    setTimeout(() => {
        messageContainer.innerHTML = '';
    }, 5000);
}