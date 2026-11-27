<?php
require_once 'check_auth.php'; // сначала проверка авторизации

// Проверка на админа 
if (!$is_admin) {
    header('Location: catalog.php');
    exit;
}

require_once 'header.php';
?>

<div class="container">
    <div class="section-title">Добавить новый товар</div>

    <div class="product-form-container">
        <form id="productForm" class="product-form">
            <div class="form-group">
                <label for="name">Название товара *</label>
                <input type="text" id="name" name="name" class="form-control">
                <span class="form-error" id="nameError"></span>
            </div>

            <div class="form-group">
                <label for="price">Цена (руб) *</label>
                <input type="number" id="price" name="price" class="form-control">
                <span class="form-error" id="priceError"></span>
            </div>

            <div class="form-group">
                <label for="description">Описание товара *</label>
                <textarea id="description" name="description" class="form-control"></textarea>
                <span class="form-error" id="descriptionError"></span>
            </div>

            <div class="form-group">
                <label for="image_url">URL изображения *</label>
                <input type="url" id="image_url" name="image_url" class="form-control">
                <span class="form-error" id="imageUrlError"></span>
            </div>

            <div class="form-actions">
                <button type="submit" class="submit-btn" id="submitBtn">Добавить товар</button>
                <button type="button" class="cancel-btn" onclick="location='catalog.php'">Отмена</button>
            </div>
        </form>

        <div id="messageContainer"></div>

        <div class="form-note">
            <small>* Поля, обязательные для заполнения</small>
        </div>
    </div>
</div>

<script src="product_validation.js"></script>

<?php require_once 'footer.php'; ?>