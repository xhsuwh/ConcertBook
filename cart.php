<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

require_once 'includes/config.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

// Очищаем корзину от несуществующих событий
mysqli_query($connect, "DELETE FROM cart WHERE event_id NOT IN (SELECT id FROM events)");

// Обработка добавления в корзину
if (isset($_GET['add'])) {
    $event_id = (int)$_GET['add'];
    
    $check = mysqli_query($connect, "SELECT * FROM cart WHERE user_id = $user_id AND event_id = $event_id");
    
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($connect, "UPDATE cart SET quantity = quantity + 1 WHERE user_id = $user_id AND event_id = $event_id");
    } else {
        $event = mysqli_fetch_assoc(mysqli_query($connect, "SELECT price FROM events WHERE id = $event_id"));
        mysqli_query($connect, "INSERT INTO cart (user_id, event_id, quantity, ticket_price) VALUES ($user_id, $event_id, 1, {$event['price']})");
    }
    
    header('Location: cart.php');
    exit;
}

// Обработка удаления
if (isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    mysqli_query($connect, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    header('Location: cart.php');
    exit;
}

// Обработка увеличения количества
if (isset($_GET['plus'])) {
    $cart_id = (int)$_GET['plus'];
    mysqli_query($connect, "UPDATE cart SET quantity = quantity + 1 WHERE id = $cart_id AND user_id = $user_id");
    header('Location: cart.php');
    exit;
}

// Обработка уменьшения количества
if (isset($_GET['minus'])) {
    $cart_id = (int)$_GET['minus'];
    $result = mysqli_query($connect, "SELECT quantity FROM cart WHERE id = $cart_id AND user_id = $user_id");
    $item = mysqli_fetch_assoc($result);
    
    if ($item['quantity'] > 1) {
        mysqli_query($connect, "UPDATE cart SET quantity = quantity - 1 WHERE id = $cart_id AND user_id = $user_id");
    } else {
        mysqli_query($connect, "DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    }
    
    header('Location: cart.php');
    exit;
}

// Получаем корзину
$cart_query = mysqli_query($connect, "
    SELECT c.id as cart_id, c.quantity, c.ticket_price, e.* 
    FROM cart c 
    JOIN events e ON c.event_id = e.id 
    WHERE c.user_id = $user_id
");

$cart_items = [];
$total = 0;

while ($item = mysqli_fetch_assoc($cart_query)) {
    $cart_items[] = $item;
    $total += $item['ticket_price'] * $item['quantity'];
}
?>

<section class="cart-page">
    <div class="container">
        <h1 class="cart-title">КОРЗИНА</h1>

        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <p class="empty-cart-text">Ваша корзина пуста</p>
                <a href="events.php" class="empty-cart-btn">Перейти к событиям</a>
            </div>
        <?php else: ?>

        <div class="cart-wrapper">
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <div class="cart-item-img">
                        <img src="assets/<?= $item['image'] ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    </div>
                    <div class="cart-item-info">
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="cart-item-artist"><?= htmlspecialchars($item['artist']) ?></p>
                        <p class="cart-item-datetime"> <?= date('d.m.Y H:i', strtotime($item['event_date'])) ?></p>
                        <p class="cart-item-venue"> <?= htmlspecialchars($item['venue']) ?></p>
                    </div>
                    
                    <div class="cart-item-quantity">
                        <a href="?minus=<?= $item['cart_id'] ?>" class="qty-btn">−</a>
                        <span class="quantity-display"><?= $item['quantity'] ?></span>
                        <a href="?plus=<?= $item['cart_id'] ?>" class="qty-btn">+</a>
                    </div>
                    
                    <div class="cart-item-total"><?= number_format($item['ticket_price'] * $item['quantity'], 0, '', ' ') ?> ₽</div>
                    <a href="?remove=<?= $item['cart_id'] ?>" class="remove-btn" onclick="return confirm('Удалить билеты?')">Удалить</a>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <h3>Итого</h3>
                <div class="summary-row">
                    <span>Билеты (<?= count($cart_items) ?> наименований)</span>
                    <span><?= number_format($total, 0, '', ' ') ?> ₽</span>
                </div>
                <div class="summary-row total">
                    <span>К оплате</span>
                    <span><?= number_format($total, 0, '', ' ') ?> ₽</span>
                </div>
                <a href="checkout.php" class="checkout-btn">Оформить заказ</a>
            </div>
        </div>

        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>