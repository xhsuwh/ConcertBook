<?php
require_once '../includes/config.php';
include 'header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$order = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM orders WHERE id = $id"));
if (!$order) {
    header('Location: orders.php');
    exit;
}

$items = mysqli_query($connect, "SELECT * FROM order_items WHERE order_id = $id");
?>

<div class="admin-page">
    <div class="container">
        <h1 class="admin-title">Детали заказа #<?= $order['order_number'] ?></h1>
        
        <div class="admin-actions">
            <a href="orders.php" class="admin-btn" style="background: #999;">← Назад</a>
        </div>
        
        <div class="order-details-card">
            <h3>Информация о заказе</h3>
            <table class="details-table">
                <tr><td><strong>Номер заказа:</strong></td><td><?= $order['order_number'] ?></td></tr>
                <tr><td><strong>Дата:</strong></td><td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td></tr>
                <tr><td><strong>Статус:</strong></td><td><?= $order['status'] ?></td></tr>
                <tr><td><strong>Способ оплаты:</strong></td><td><?= $order['payment_method'] ?></td></tr>
                <tr><td><strong>Итого:</strong></td><td><?= number_format($order['total'], 0, '', ' ') ?> ₽</td></tr>
            </table>
        </div>
        
        <div class="order-details-card">
            <h3>Данные клиента</h3>
            <table class="details-table">
                <tr><td><strong>Имя:</strong></td><td><?= htmlspecialchars($order['customer_name']) ?></td></tr>
                <tr><td><strong>Email:</strong></td><td><?= htmlspecialchars($order['customer_email']) ?></td></tr>
                <tr><td><strong>Телефон:</strong></td><td><?= htmlspecialchars($order['customer_phone']) ?></td></tr>
            </table>
        </div>
        
        <div class="order-details-card">
            <h3>Билеты в заказе</h3>
            <table class="admin-table">
                <thead><tr><th