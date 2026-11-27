<?php
require_once 'check_auth.php';

// добавляем проверку на пользователя 
if (!$is_logged_in) {
    header('Location: index.php');
    exit;
}

require_once 'header.php';
require_once 'db.php';

$user_id = $_SESSION['user_id'];
$query = "SELECT name, email, password FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<div class="container">
    <div class="section-title">Личный кабинет</div>
    
    <div class="profile-card">
        <div class="profile-details">
            <div class="detail-row">
                <span class="detail-label">ID пользователя:</span>
                <span class="detail-value">#<?php echo $user_id; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Имя:</span>
                <span class="detail-value"><?php echo $user['name'] ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span class="detail-value"><?php echo $user['email'] ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Пароль:</span>
                <span class="detail-value password-field">
                    <?php echo '********'; ?>
                </span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Статус:</span>
                <span class="detail-value active">Активен</span>
            </div>
        </div>
    </div>
</div>

<style>
.container {
    padding: 20px;
}

.section-title {
    text-align: center;
    color: #333;
    margin-bottom: 30px;
    font-size: 28px;
    font-weight: 600;
}

.profile-card {
    max-width: 600px;
    margin: 0 auto;
    background: #424242;
    border-radius: 15px;
    padding: 30px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

.profile-details {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 10px;
    padding: 25px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    color: #555;
    font-size: 16px;
    font-weight: 500;
}

.detail-value {
    color: #222;
    font-size: 16px;
    font-weight: 600;
}

.detail-value.active {
    color: #2ecc71;
    background: rgba(46, 204, 113, 0.1);
    padding: 5px 12px;
    border-radius: 20px;
    font-weight: 600;
}

.password-field {
    color: #666;
    font-family: 'Courier New', monospace;
    letter-spacing: 3px;
    background: #f8f9fa;
    padding: 6px 12px;
    border-radius: 6px;
    border: 1px solid #e0e0e0;
}

</style>

<?php require_once 'footer.php'; ?>