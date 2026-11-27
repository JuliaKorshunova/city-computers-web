<?php
require_once 'check_auth.php'; 

// добавляем проверку на пользователя 
if (!$is_logged_in) {
    header('Location: index.php');
    exit;
}

// Проверка на админа или менеджера 
if (!$is_admin && !$is_manager) {
    header('Location: index.php');
    exit;
}

require_once 'header.php';
?>

<div class="admin-section">
    <div class="form-section">
        <h3>Поиск заказа по ID</h3>
        <form id="searchOrderForm" class="contact-form">
            <div class="form-group">
                <label class="form-label" for="searchOrderId">ID заказа</label>
                <input type="number" class="form-control" id="searchOrderId" placeholder="Введите ID заказа" min="1">
            </div>
            <div class="form-action">
                <button type="submit" class="submit-btn">Найти заказ</button>
                <button type="button" class="cancel-btn" id="clearOrderSearchBtn">Очистить</button>
            </div>
        </form>
    </div>

    <div class="form-section">
        <h3 id="orderFormTitle">Добавить новый заказ</h3>
        <form id="orderForm" class="contact-form">
            <input type="hidden" id="orderId">
            
            <div class="form-group">
                <label class="form-label" for="orderUserId">ID пользователя</label>
                <input type="number" class="form-control" id="orderUserId" placeholder="Введите ID пользователя" min="1">
                <span class="error-message" id="userIdError"></span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="orderProductId">ID товара</label>
                <input type="number" class="form-control" id="orderProductId" placeholder="Введите ID товара" min="1">
                <span class="error-message" id="productIdError"></span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="orderQuantity">Количество</label>
                <input type="number" class="form-control" id="orderQuantity" placeholder="Введите количество" min="1" value="1">
                <span class="error-message" id="quantityError"></span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="orderTotalPrice">Общая сумма</label>
                <input type="number" class="form-control" id="orderTotalPrice" placeholder="Введите общую сумму" min="0" step="0.01">
                <span class="error-message" id="totalPriceError"></span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="orderStatus">Статус заказа</label>
                <select class="form-control" id="orderStatus">
                    <option value="">Выберите статус</option>
                    <option value="new">Новый</option>
                    <option value="processing">В обработке</option>
                    <option value="completed">Завершен</option>
                    <option value="cancelled">Отменен</option>
                </select>
                <span class="error-message" id="statusError"></span>
            </div>
            
            <div class="form-action">
                <button type="submit" class="submit-btn" id="saveOrderBtn">Сохранить заказ</button>
                <button type="button" class="cancel-btn" id="cancelOrderBtn" style="display: none;">Отмена</button>
            </div>
        </form>
    </div>
</div>

<div class="orders-list">
    <div class="list-header">
        <h3>Список заказов</h3>
        <div>
            <button class="show-all-btn" onclick="loadOrders()">Показать все</button>
        </div>
    </div>
    <div class="table-container">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ID пользователя</th>
                    <th>ID товара</th>
                    <th>Количество</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody id="ordersBody">
                <tr>
                    <td colspan="7" style="text-align: center;">Загрузка данных...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<div id="orderMessage" style="display: none;"></div>
<script src="orders_validators_admin.js"></script>
<?php require_once 'footer.php'; ?>