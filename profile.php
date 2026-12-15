<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

require_once 'includes/config.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

// Получаем заказы пользователя
$orders_query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
$orders = mysqli_query($connect, $orders_query);
?>

<section class="profile-page">
    <div class="container">
        <h1 class="profile-title">Личный кабинет</h1>
        
        <div class="profile-wrapper">
            <div class="profile-sidebar">
                <div class="profile-avatar">
                    <div class="avatar-placeholder">👤</div>
                    <h3><?= htmlspecialchars($_SESSION['user_name']) ?></h3>
                    <p><?= htmlspecialchars($_SESSION['user_email']) ?></p>
                    <p><?= htmlspecialchars($_SESSION['user_phone'] ?? 'Телефон не указан') ?></p>
                    <a href="logout.php" class="logout-btn">Выйти</a>
                </div>
            </div>
            
            <div class="profile-content">
                <div class="profile-tabs">
                    <button class="tab-btn active" data-tab="orders">Мои заказы</button>
                </div>
                
                <div class="tab-content active" id="orders-tab">
                    <?php if (mysqli_num_rows($orders) == 0): ?>
                        <div class="no-orders">
                            <p>У вас пока нет заказов</p>
                            <a href="events.php" class="btn-buy">Купить билеты</a>
                        </div>
                    <?php else: ?>
                        <div class="orders-list">
                            <?php while($order = mysqli_fetch_assoc($orders)): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <span class="order-number">Заказ #<?= $order['order_number'] ?></span>
                                    <span class="order-date">от <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></span>
                                    <span class="order-status status-<?= $order['status'] ?>">
                                        <?php
                                        switch($order['status']) {
                                            case 'pending': echo ' Ожидает оплаты'; break;
                                            case 'paid': echo ' Оплачен'; break;
                                            case 'completed': echo ' Завершён'; break;
                                            case 'cancelled': echo ' Отменён'; break;
                                        }
                                        ?>
                                    </span>
                                </div>
                                <div class="order-body">
                                    <?php
                                    $items_query = mysqli_query($connect, "SELECT * FROM order_items WHERE order_id = {$order['id']}");
                                    while($item = mysqli_fetch_assoc($items_query)):
                                    ?>
                                    <div class="order-item">
                                        <div class="order-item-info">
                                            <strong><?= htmlspecialchars($item['event_name']) ?></strong>
                                            <p> <?= date('d.m.Y H:i', strtotime($item['event_date'])) ?></p>
                                            <p> <?= htmlspecialchars($item['venue']) ?></p>
                                        </div>
                                        <div class="order-item-details">
                                            <span><?= $item['quantity'] ?> билет(а)</span>
                                            <span><?= number_format($item['price'] * $item['quantity'], 0, '', ' ') ?> ₽</span>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </div>
                                <div class="order-footer">
                                    <span class="order-total">Итого: <?= number_format($order['total'], 0, '', ' ') ?> ₽</span>
                                    <?php if($order['status'] == 'pending'): ?>
                                        <button class="pay-btn" onclick="alert('Оплата в разработке')">Оплатить</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>