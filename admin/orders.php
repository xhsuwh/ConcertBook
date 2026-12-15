<?php
require_once '../includes/config.php';
include 'header.php';

// Фильтрация
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Обновление статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    mysqli_query($connect, "UPDATE orders SET status = '$status' WHERE id = $id");
    header('Location: orders.php?status=' . $status_filter . '&date_from=' . $date_from . '&date_to=' . $date_to);
    exit;
}

// Построение запроса
$where = [];
if ($status_filter != 'all') {
    $where[] = "status = '$status_filter'";
}
if ($date_from) {
    $where[] = "DATE(created_at) >= '$date_from'";
}
if ($date_to) {
    $where[] = "DATE(created_at) <= '$date_to'";
}
$where_sql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$query = "SELECT * FROM orders $where_sql ORDER BY id DESC";
$orders = mysqli_query($connect, $query);
?>

<div class="admin-page">
    <div class="container">
        <h1 class="admin-title">Управление заказами</h1>
        
        <div class="admin-actions">
            <a href="index.php" class="admin-btn" style="background: #999;">← Назад</a>
        </div>
        
        <!-- Фильтры -->
        <div class="filters-box">
            <form method="GET" class="filter-form">
                <select name="status">
                    <option value="all" <?= $status_filter == 'all' ? 'selected' : '' ?>>Все статусы</option>
                    <option value="pending" <?= $status_filter == 'pending' ? 'selected' : '' ?>>Ожидает</option>
                    <option value="paid" <?= $status_filter == 'paid' ? 'selected' : '' ?>>Оплачен</option>
                    <option value="completed" <?= $status_filter == 'completed' ? 'selected' : '' ?>>Завершён</option>
                    <option value="cancelled" <?= $status_filter == 'cancelled' ? 'selected' : '' ?>>Отменён</option>
                </select>
                <input type="date" name="date_from" placeholder="Дата от" value="<?= $date_from ?>">
                <input type="date" name="date_to" placeholder="Дата до" value="<?= $date_to ?>">
                <button type="submit" class="filter-btn">Применить</button>
                <a href="orders.php" class="reset-btn">Сбросить</a>
            </form>
        </div>
        
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Номер заказа</th>
                        <th>Клиент</th>
                        <th>Email</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td><?= $order['order_number'] ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= htmlspecialchars($order['customer_email']) ?></td>
                        <td><?= number_format($order['total'], 0, '', ' ') ?> ₽</td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="id" value="<?= $order['id'] ?>">
                                <select name="status" class="status-select">
                                    <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Ожидает</option>
                                    <option value="paid" <?= $order['status'] == 'paid' ? 'selected' : '' ?>>Оплачен</option>
                                    <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Завершён</option>
                                    <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Отменён</option>
                                </select>
                                <button type="submit" name="update_status" class="save-status-btn">✓</button>
                            </form>
                        </td>
                        <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                        <td>
                            <a href="order_details.php?id=<?= $order['id'] ?>" class="view-btn">Детали</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>