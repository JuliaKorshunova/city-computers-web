const ORDERS_API_URL = 'api_orders.php';

// Состояние
let currentOrderDisplayMode = 'all';

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Получаем DOM элементы
    const orderForm = document.getElementById('orderForm');
    const searchOrderForm = document.getElementById('searchOrderForm');
    const cancelOrderBtn = document.getElementById('cancelOrderBtn');
    const clearOrderSearchBtn = document.getElementById('clearOrderSearchBtn');
    const saveOrderBtn = document.getElementById('saveOrderBtn');
    const orderFormTitle = document.getElementById('orderFormTitle');
    const orderIdInput = document.getElementById('orderId');
    const orderMessage = document.getElementById('orderMessage');
    const ordersBody = document.getElementById('ordersBody');

    // Обработчики событий
    orderForm.addEventListener('submit', handleOrderFormSubmit);
    searchOrderForm.addEventListener('submit', handleSearchOrderFormSubmit);
    
    if (cancelOrderBtn) cancelOrderBtn.addEventListener('click', resetOrderForm);
    if (clearOrderSearchBtn) clearOrderSearchBtn.addEventListener('click', clearOrderSearch);
    if (document.getElementById('show-all-btn')) {
        document.getElementById('show-all-btn').addEventListener('click', loadOrders);
    }

    // Загружаем заказы при загрузке страницы
    loadOrders();
});


// Загрузка всех заказов
async function loadOrders() {
    try {
        showOrderLoading(true);
        
        const response = await fetch(`${ORDERS_API_URL}`, {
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
            renderOrdersTable(result.data);
            currentOrderDisplayMode = 'all';
        } else {
            showOrderMessage('Ошибка загрузки заказов: ' + result.message, 'error');
            ordersBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Ошибка загрузки данных</td></tr>';
        }
    } catch (error) {
        console.error('Error loading orders:', error);
        showOrderMessage('Ошибка загрузки заказов: ' + error.message, 'error');
        ordersBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Ошибка загрузки данных</td></tr>';
    } finally {
        showOrderLoading(false);
    }
}

// Поиск заказа по ID
async function searchOrderById(id) {
    if (!id || isNaN(id) || id <= 0) {
        showOrderMessage('Введите корректный ID заказа', 'error');
        return;
    }

    try {
        showOrderLoading(true);
        ordersBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Поиск заказа...</td></tr>';

        const response = await fetch(`${ORDERS_API_URL}?id=${id}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            // Если статус 404 (не найдено)
            if (response.status === 404) {
                const result = await response.json();
                showOrderMessage(result.message || 'Заказ не найден', 'error');
                ordersBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Заказ не найден</td></tr>';
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            renderOrdersTable([result.data]);
            currentOrderDisplayMode = 'single';
            showOrderMessage('Заказ найден', 'success');
        } else {
            showOrderMessage(result.message || 'Заказ не найден', 'error');
            ordersBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Заказ не найден</td></tr>';
        }
    } catch (error) {
        console.error('Error searching order:', error);
        showOrderMessage('Ошибка поиска: ' + error.message, 'error');
        ordersBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Ошибка поиска</td></tr>';
    } finally {
        showOrderLoading(false);
    }
}

// Добавление нового заказа
async function addOrder(orderData) {
    try {
        showOrderLoading(true);

        const response = await fetch(ORDERS_API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(orderData)
        });

        const result = await response.json();

        if (!response.ok) {
            // Проверяем, есть ли ошибки
            if (result.message) {
                if (result.message.toLowerCase().includes('пользователь') || result.message.toLowerCase().includes('user')) {
                    showFieldError('orderUserId', 'userIdError', 'Пользователь не существует');
                }
                if (result.message.toLowerCase().includes('товар') || result.message.toLowerCase().includes('product')) {
                    showFieldError('orderProductId', 'productIdError', 'Товар не существует');
                }
                showOrderMessage(result.message, 'error');
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        if (result.success) {
            showOrderMessage('Заказ успешно добавлен! ID: ' + result.data.id, 'success');
            resetOrderForm();
            loadOrders();
        } else {
            const errorMessage = result.errors ? result.errors.join('. ') : result.message;
            showOrderMessage('Ошибка при добавлении: ' + errorMessage, 'error');
        }
    } catch (error) {
        console.error('Error adding order:', error);
        showOrderMessage('Ошибка при добавлении: ' + error.message, 'error');
    } finally {
        showOrderLoading(false);
    }
}

// Обновление заказа
async function updateOrder(id, orderData) {
    try {
        showOrderLoading(true);

        const response = await fetch(ORDERS_API_URL, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: parseInt(id),
                ...orderData
            })
        });

        const result = await response.json();

        if (!response.ok) {
            // Проверяем, есть ли ошибки
            if (result.message) {
                if (result.message.toLowerCase().includes('пользователь') || result.message.toLowerCase().includes('user')) {
                    showFieldError('orderUserId', 'userIdError', 'Пользователь не существует');
                }
                if (result.message.toLowerCase().includes('товар') || result.message.toLowerCase().includes('product')) {
                    showFieldError('orderProductId', 'productIdError', 'Товар не существует');
                }
                showOrderMessage(result.message, 'error');
                return;
            }
            
            // Если статус 404 (не найдено)
            if (response.status === 404) {
                showOrderMessage(result.message || 'Заказ не найден', 'error');
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        if (result.success) {
            showOrderMessage(result.message || 'Заказ успешно обновлен!', 'success');
            resetOrderForm();
            loadOrders();
        } else {
            const errorMessage = result.errors ? result.errors.join('. ') : result.message;
            showOrderMessage(errorMessage || 'Ошибка при обновлении', 'error');
        }
    } catch (error) {
        console.error('Error updating order:', error);
        showOrderMessage('Ошибка при обновлении: ' + error.message, 'error');
    } finally {
        showOrderLoading(false);
    }
}

// Удаление заказа
async function deleteOrder(id) {
    if (!confirm("Вы уверены, что хотите удалить этот заказ? Это действие нельзя отменить.")) {
        return;
    }

    try {
        showOrderLoading(true);

        const response = await fetch(ORDERS_API_URL, {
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
                showOrderMessage(result.message || 'Заказ не найден', 'error');
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            showOrderMessage(result.message || 'Заказ успешно удален!', 'success');
            if (currentOrderDisplayMode === 'all') {
                loadOrders();
            } else {
                document.getElementById('searchOrderId').value = "";
                loadOrders();
            }
        } else {
            showOrderMessage(result.message || 'Ошибка при удалении', 'error');
        }
    } catch (error) {
        console.error('Error deleting order:', error);
        showOrderMessage('Ошибка при удалении: ' + error.message, 'error');
    } finally {
        showOrderLoading(false);
    }
}

// Валидация формы заказа
function validateOrderForm() {
    const userId = document.getElementById('orderUserId').value.trim();
    const productId = document.getElementById('orderProductId').value.trim();
    const quantity = document.getElementById('orderQuantity').value.trim();
    const totalPrice = document.getElementById('orderTotalPrice').value.trim();
    const status = document.getElementById('orderStatus').value;
    const orderId = orderIdInput.value;

    clearOrderErrorMessages();
    let isValid = true;

    // Валидация ID пользователя
    if (userId === '') {
        showFieldError('orderUserId', 'userIdError', 'Введите ID пользователя');
        isValid = false;
    } else if (isNaN(userId) || parseInt(userId) <= 0) {
        showFieldError('orderUserId', 'userIdError', 'ID пользователя должен быть положительным числом');
        isValid = false;
    }

    // Валидация ID товара
    if (productId === '') {
        showFieldError('orderProductId', 'productIdError', 'Введите ID товара');
        isValid = false;
    } else if (isNaN(productId) || parseInt(productId) <= 0) {
        showFieldError('orderProductId', 'productIdError', 'ID товара должен быть положительным числом');
        isValid = false;
    }

    // Валидация количества
    if (quantity === '') {
        showFieldError('orderQuantity', 'quantityError', 'Введите количество');
        isValid = false;
    } else if (isNaN(quantity) || parseInt(quantity) <= 0) {
        showFieldError('orderQuantity', 'quantityError', 'Количество должно быть положительным числом');
        isValid = false;
    } else if (parseInt(quantity) > 9999) {
        showFieldError('orderQuantity', 'quantityError', 'Количество не должно превышать 9999');
        isValid = false;
    }

    // Валидация общей суммы
    if (totalPrice === '') {
        showFieldError('orderTotalPrice', 'totalPriceError', 'Введите общую сумму');
        isValid = false;
    } else if (isNaN(totalPrice) || parseFloat(totalPrice) < 0) {
        showFieldError('orderTotalPrice', 'totalPriceError', 'Сумма должна быть положительным числом или нулем');
        isValid = false;
    } else if (parseFloat(totalPrice) > 99999999.99) {
        showFieldError('orderTotalPrice', 'totalPriceError', 'Сумма слишком большая');
        isValid = false;
    } else {
        // Проверяем, что не более 2 десятичных знаков
        const priceParts = totalPrice.split('.');
        if (priceParts.length > 1 && priceParts[1].length > 2) {
            showFieldError('orderTotalPrice', 'totalPriceError', 'Сумма должна содержать не более 2 знаков после запятой');
            isValid = false;
        }
    }

    // Валидация статуса
    if (status === '') {
        showFieldError('orderStatus', 'statusError', 'Выберите статус заказа');
        isValid = false;
    } else {
        const allowedStatuses = ['new', 'processing', 'completed', 'cancelled'];
        if (!allowedStatuses.includes(status)) {
            showFieldError('orderStatus', 'statusError', 'Неверный статус заказа');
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
function clearOrderErrorMessages() {
    // Убираем класс error у полей ввода
    const inputElements = document.querySelectorAll('#orderForm .form-control');
    inputElements.forEach(element => {
        element.classList.remove('error');
    });

    // Скрываем сообщения об ошибках
    const errorElements = document.querySelectorAll('#orderForm .error-message');
    errorElements.forEach(element => {
        element.textContent = '';
        element.classList.remove('show');
    });
}

// Отображение заказов в таблице
function renderOrdersTable(orders) {
    if (!orders || orders.length === 0) {
        ordersBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Нет заказов</td></tr>';
        return;
    }

    let html = '';
    
    orders.forEach(order => {
        let statusClass = '';
        let statusText = '';
        
        switch(order.status) {
            case 'processing':
                statusClass = 'status-processing';
                statusText = 'В обработке';
                break;
            case 'completed':
                statusClass = 'status-completed';
                statusText = 'Завершен';
                break;
            case 'cancelled':
                statusClass = 'status-cancelled';
                statusText = 'Отменен';
                break;
            default:
                statusClass = 'status-new';
                statusText = 'Новый';
        }
        
        html += `
            <tr>
                <td>${order.id}</td>
                <td>${order.user_id}</td>
                <td>${order.product_id}</td>
                <td>${order.quantity}</td>
                <td>${order.total_price}</td>
                <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                <td>
                    <div class="actions-cell">
                        <button class="action-btn edit-btn" onclick="editOrder(${order.id})">Изменить</button>
                        <button class="action-btn delete-btn" onclick="deleteOrder(${order.id})">Удалить</button>
                    </div>
                </td>
            </tr>`;
    });
    
    ordersBody.innerHTML = html;
}

// Получить текстовое представление статуса
function getStatusText(status) {
    const statuses = {
        'new': 'Новый',
        'processing': 'В обработке',
        'completed': 'Завершен',
        'cancelled': 'Отменен'
    };
    return statuses[status] || status;
}

// Редактирование заказа
async function editOrder(id) {
    try {
        showOrderLoading(true);

        const response = await fetch(`${ORDERS_API_URL}?id=${id}`, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            // Если статус 404 (не найдено)
            if (response.status === 404) {
                const result = await response.json();
                showOrderMessage(result.message || 'Заказ не найден', 'error');
                return;
            }
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();

        if (result.success) {
            const order = result.data;
            
            orderIdInput.value = order.id;
            document.getElementById('orderUserId').value = order.user_id;
            document.getElementById('orderProductId').value = order.product_id;
            document.getElementById('orderQuantity').value = order.quantity;
            document.getElementById('orderTotalPrice').value = order.total_price;
            document.getElementById('orderStatus').value = order.status;
            
            orderFormTitle.textContent = 'Редактировать заказ';
            saveOrderBtn.textContent = 'Сохранить изменения';
            cancelOrderBtn.style.display = 'block';
            
            showOrderMessage('Заполните форму для редактирования', 'success');
        } else {
            showOrderMessage(result.message || 'Заказ не найден', 'error');
        }
    } catch (error) {
        console.error('Error loading order:', error);
        showOrderMessage('Ошибка загрузки заказа: ' + error.message, 'error');
    } finally {
        showOrderLoading(false);
    }
}

// Сброс формы заказа
function resetOrderForm() {
    orderForm.reset();
    document.getElementById('orderQuantity').value = 1;
    orderIdInput.value = '';
    orderFormTitle.textContent = 'Добавить новый заказ';
    saveOrderBtn.textContent = 'Сохранить заказ';
    cancelOrderBtn.style.display = 'none';
    clearOrderErrorMessages();
}

// Очистка поиска заказа
function clearOrderSearch() {
    document.getElementById('searchOrderId').value = '';
    loadOrders();
}

// Показать/скрыть индикатор загрузки
function showOrderLoading(isLoading) {
    const buttons = document.querySelectorAll('button');
    buttons.forEach(button => {
        if (isLoading) {
            button.disabled = true;
        } else {
            button.disabled = false;
        }
    });
    
    // Показываем индикатор загрузки в таблице
    if (isLoading && ordersBody.innerHTML.includes('Загрузка данных...') === false) {
        ordersBody.innerHTML = '<tr><td colspan="7" style="text-align: center;">Загрузка...</td></tr>';
    }
}

// Показать сообщение для заказов
function showOrderMessage(text, type) {
    if (orderMessage) {
        orderMessage.textContent = text;
        orderMessage.className = type + '-message';
        orderMessage.style.display = 'block';
        
        setTimeout(() => {
            orderMessage.style.display = 'none';
        }, 5000);
    } else {
        alert(text);
    }
}

// Обработка отправки формы заказа
async function handleOrderFormSubmit(event) {
    event.preventDefault();
    
    if (!validateOrderForm()) {
        showOrderMessage('Исправьте ошибки в форме перед отправкой', 'error');
        return;
    }

    const orderData = {
        user_id: parseInt(document.getElementById('orderUserId').value.trim()),
        product_id: parseInt(document.getElementById('orderProductId').value.trim()),
        quantity: parseInt(document.getElementById('orderQuantity').value.trim()),
        total_price: parseFloat(document.getElementById('orderTotalPrice').value.trim()),
        status: document.getElementById('orderStatus').value
    };

    const orderId = orderIdInput.value;

    if (orderId) {
        // Редактирование существующего заказа
        await updateOrder(orderId, orderData);
    } else {
        // Добавление нового заказа
        await addOrder(orderData);
    }
}

// Обработка поиска заказа
async function handleSearchOrderFormSubmit(event) {
    event.preventDefault();
    
    const searchId = document.getElementById('searchOrderId').value.trim();
    
    if (!searchId) {
        showOrderMessage('Введите ID заказа для поиска', 'error');
        return;
    }

    await searchOrderById(searchId);
}