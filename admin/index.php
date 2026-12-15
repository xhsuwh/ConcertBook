<?php
require_once '../includes/config.php';
include 'header.php';

// Статистика
$total_events = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM events"))['count'];
$total_orders = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM orders"))['count'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'"))['count'];
$total_messages = mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) as count FROM messages WHERE is_read = 0"))['count'];
$total_revenue = mysqli_fetch_assoc(mysqli_query($connect, "SELECT SUM(total) as total FROM orders WHERE status = 'paid' OR status = 'completed'"))['total'];

// Последние заказы
$recent_orders = mysqli_query($connect, "SELECT * FROM orders ORDER BY id DESC LIMIT 5");
?>

<div class="admin-dashboard">
    <div class="container">
        <h1 class="admin-title">Панель управления</h1>

        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-number"><?= $total_events ?></div>
                <div class="stat-label">Событий</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_orders ?></div>
                <div class="stat-label">Заказов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $pending_orders ?></div>
                <div class="stat-label">Новых заказов</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_messages ?></div>
                <div class="stat-label">Непрочитанных</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= number_format($total_revenue ?? 0, 0, '', ' ') ?> ₽</div>
                <div class="stat-label">Выручка</div>
            </div>
        </div>

        <div class="admin-sections">
            <div class="section-card">
                <h3>Управление событиями</h3>
                <p>Добавление, редактирование, удаление мероприятий</p>
                <a href="events.php" class="admin-btn">Перейти →</a>
            </div>
            <div class="section-card">
                <h3>Управление категориями</h3>
                <p>Добавление, редактирование, удаление категорий</p>
                <a href="categories.php" class="admin-btn">Перейти →</a>
            </div>
            <div class="section-card">
                <h3>Управление заказами</h3>
                <p>Просмотр, изменение статуса заказов</p>
                <a href="orders.php" class="admin-btn">Перейти →</a>
            </div>
            <div class="section-card">
                <h3>Сообщения</h3>
                <p>Просмотр сообщений от пользователей</p>
                <a href="messages.php" class="admin-btn">Перейти →</a>
            </div>
        </div>

        <div class="recent-orders">
            <h2>Последние заказы</h2>
            <table class="admin-table">
                <thead>
                    <tr><th>№ заказа</th><th>Клиент</th><th>Сумма</th><th>Статус</th><th>Дата</th></tr>
                </thead>
                <tbody>
                    <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                    <tr>
                        <td><?= $order['order_number'] ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= number_format($order['total'], 0, '', ' ') ?> ₽</td>
                        <td><span class="status-badge status-<?= $order['status'] ?>"><?= $order['status'] ?></span></td>
                        <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>