<?php
require_once 'check_auth.php';

// добавляем проверку на админа 
if (!$is_admin) {
    header('Location: catalog.php');
    exit;
}

require_once 'header.php';

require_once 'db.php';

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}
?>

<div class="container">
    <div class="section-title">Редактирование товаров</div>

    <div id="messageContainer"></div>

    <div class="products-edit-list">
        <?php if (empty($products)): ?>
            <p class="no-products">Товары не найдены</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <form class="edit-product-form" data-product-id="<?php echo $product['id']; ?>">
                    <div class="form-card">
                        <h3>Товар #<?php echo $product['id']; ?></h3>

                        <div class="form-group">
                            <label class="form-label">Название товара *</label>
                            <input type="text" class="form-control" name="name" value="<?php echo $product['name']; ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Цена (руб) *</label>
                            <input type="number" class="form-control" name="price" value="<?php echo $product['price']; ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ссылка на изображение *</label>
                            <input type="url" class="form-control" name="image_url"
                                value="<?php echo $product['image_url']; ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Описание *</label>
                            <textarea class="form-control" name="description"
                                rows="3"><?php echo $product['description']; ?></textarea>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="submit-btn" id="submitBtn">Обновить товар</button>
                            <button type="button" class="cancel-btn" onclick="location='catalog.php'">Отмена</button>
                        </div>

                        <div class="form-note">* Поля обязательные для заполнения</div>
                    </div>
                </form>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="edit_products.js"></script>

<?php require_once 'footer.php'; ?>