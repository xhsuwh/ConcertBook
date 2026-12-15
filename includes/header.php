<?php
if (!isset($skip_session_check)) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
$cart_count = 0;
if ($isLoggedIn) {
    require_once 'config.php';
    $result = mysqli_query($connect, "SELECT SUM(quantity) as count FROM cart WHERE user_id = {$_SESSION['user_id']}");
    $data = mysqli_fetch_assoc($result);
    $cart_count = $data['count'] ?? 0;
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConcertBook - Билеты на концерты и события</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/png" href="assets/img/favicon.png">
</head>
<body>

<header class="header">
    <div class="logo">
        <a href="index.php" class="logo-link">
            <h1 class="logo-text">Concert<span>Book</span></h1>
        </a>
    </div>
    <div class="nav">
        <nav class="navigation">
            <a href="index.php" class="nav_link <?= $current_page == 'index.php' ? 'active' : '' ?>">ГЛАВНАЯ</a>
            <a href="events.php" class="nav_link <?= $current_page == 'events.php' ? 'active' : '' ?>">СОБЫТИЯ</a>
            <a href="about.php" class="nav_link <?= $current_page == 'about.php' ? 'active' : '' ?>">О НАС</a>
            <a href="contacts.php" class="nav_link <?= $current_page == 'contacts.php' ? 'active' : '' ?>">КОНТАКТЫ</a>
            
            <?php if ($isLoggedIn): ?>
                <a href="profile.php" class="nav_link <?= $current_page == 'profile.php' ? 'active' : '' ?>">
                    <?= htmlspecialchars($_SESSION['user_name']) ?>
                </a>
                <a href="cart.php" class="nav_link cart-link <?= $current_page == 'cart.php' ? 'active' : '' ?>">
                  КОРЗИНА <?= $cart_count > 0 ? "<span class='cart-count'>$cart_count</span>" : '' ?>
                </a>
                <a href="logout.php" class="nav_link">ВЫХОД</a>
            <?php else: ?>
                <a href="login.php" class="nav_link <?= $current_page == 'login.php' ? 'active' : '' ?>">ВХОД</a>
                <a href="register.php" class="nav_link <?= $current_page == 'register.php' ? 'active' : '' ?>">РЕГИСТРАЦИЯ</a>
            <?php endif; ?>
        </nav>
    </div>
</header>