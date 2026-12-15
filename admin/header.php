<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - ConcertBook</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
</head>
<body>

<header class="admin-header">
    <div class="admin-logo">
        <a href="index.php">ConcertBook<span>Admin</span></a>
    </div>
    <nav class="admin-nav">
        <a href="index.php">Главная</a>
        <a href="events.php">События</a>
        <a href="categories.php">Категории</a>
        <a href="orders.php">Заказы</a>
        <a href="messages.php">Сообщения</a>
        <a href="logout.php">Выход</a>
    </nav>
</header>