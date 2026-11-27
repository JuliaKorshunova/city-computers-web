<?php 
require_once 'check_auth.php';
require_once 'header.php'; 
?>
<div class="container">
    <div class="section-title">Карточка товара</div>
    <?php
    require_once 'db.php';
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        echo '<div class="product-detail-card">';
        echo '<img src="' . $product['image_url'] . '">';
        echo '<div class="product-detail-info">';
        echo '<div class="product-detail-name">' . $product['name'] . '</div>';
        echo '<div class="product-detail-price">' . $product['price'] . ' руб.</div>';
        echo '<div class="product-description">';
        echo '<div class="description-title">Характеристики:</div>';
        echo '<div class="description-text">' . $product['description'] . '</div>';
        echo '</div>';
        echo '<a href="catalog.php" class="back-link">Назад в каталог</a>';
        echo '</div>';
        echo '</div>';
    } else {
        echo '<div class="error-message">Товар не найден</div>';
    }
    ?>
</div>
<?php require_once 'footer.php'; ?>