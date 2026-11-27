<?php 
require_once 'check_auth.php';
require_once 'header.php'; ?>
<div class="container">
    <div class="catalog-header">
        <div class="section-title">Каталог товаров</div>

        <?php if ($is_admin): ?>
        <div class="header-actions">
            <a href="edit_products.php" class="edit-products-btn">Редактировать товары</a>
            <a href="add_product.php" class="add-product-btn">Добавить товар</a>
        </div>
        <?php endif; ?>
    </div>

    <div class="products">
        <?php
        require_once 'db.php';
        $result = mysqli_query($conn, "SELECT * FROM products");
        $products = [];

        while ($row = mysqli_fetch_assoc($result)) {
            array_push($products, $row);
        }

        foreach ($products as $product) {
            $image = $product['image_url'];
            $name = $product['name'];
            $price = $product['price'];
            $id = $product['id'];

            echo '<div class="product">';
            echo '<img src="' . $image . '">';
            echo '<div class="product-info">';
            echo '<div class="product-name">' . $name . '</div>';
            echo '<div class="product-price">' . $price . ' руб.</div>';
            echo '</div>';
            echo '<a href="product.php?id=' . $id . '">Подробнее</a>';
            echo '</div>';
        }
        ?>
    </div>
</div>
<?php require_once 'footer.php'; ?>