<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

require_once 'includes/config.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';
$order_number = '';

// ===== 1. ОЧИСТКА КОРЗИНЫ ОТ НЕВАЛИДНЫХ ЗАПИСЕЙ =====
mysqli_query($connect, "DELETE FROM cart WHERE event_id = 0 OR event_id IS NULL");
mysqli_query($connect, "DELETE FROM cart WHERE event_id NOT IN (SELECT id FROM events)");

// ===== 2. ПОЛУЧАЕМ КОРЗИНУ =====
$cart_query = mysqli_query($connect, "
    SELECT c.id as cart_id, c.quantity, c.ticket_price, e.* 
    FROM cart c 
    INNER JOIN events e ON c.event_id = e.id 
    WHERE c.user_id = $user_id
");

$cart_items = [];
$total = 0;

while ($item = mysqli_fetch_assoc($cart_query)) {
    $cart_items[] = $item;
    $total += $item['ticket_price'] * $item['quantity'];
}

if (empty($cart_items)) {
    // Если корзина пуста, перенаправляем
    header('Location: cart.php?empty=1');
    exit;
}

$user = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM users WHERE id = $user_id"));

// ===== 3. ОБРАБОТКА ФОРМЫ =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    $email = mysqli_real_escape_string($connect, trim($_POST['email']));
    $phone = mysqli_real_escape_string($connect, trim($_POST['phone']));
    $payment_method = mysqli_real_escape_string($connect, $_POST['payment_method']);
    
    if (empty($name) || empty($email) || empty($phone)) {
        $error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверный формат email';
    } else {
        // ЕЩЕ РАЗ ПРОВЕРЯЕМ КОРЗИНУ ПЕРЕД ОФОРМЛЕНИЕМ
        $check_query = mysqli_query($connect, "
            SELECT COUNT(*) as valid_count 
            FROM cart c 
            INNER JOIN events e ON c.event_id = e.id 
            WHERE c.user_id = $user_id
        ");
        $check_result = mysqli_fetch_assoc($check_query);
        
        if ($check_result['valid_count'] == 0) {
            $error = 'Ваша корзина пуста или содержит недействительные товары';
            header('Location: cart.php');
            exit;
        }
        
        $order_number = 'ORD' . date('Ymd') . '_' . $user_id . '_' . time();
        
        // Начинаем транзакцию
        mysqli_begin_transaction($connect);
        
        try {
            $order_query = "INSERT INTO orders (user_id, order_number, customer_name, customer_email, customer_phone, total, payment_method, status) 
                            VALUES ($user_id, '$order_number', '$name', '$email', '$phone', $total, '$payment_method', 'pending')";
            
            if (!mysqli_query($connect, $order_query)) {
                throw new Exception('Ошибка при создании заказа: ' . mysqli_error($connect));
            }
            
            $order_id = mysqli_insert_id($connect);
            
            foreach ($cart_items as $item) {
                $event_id = (int)$item['event_id'];
                
                // Проверяем существование события
                $check_event = mysqli_query($connect, "SELECT id, tickets_available FROM events WHERE id = $event_id");
                $event_data = mysqli_fetch_assoc($check_event);
                
                if (!$event_data) {
                    throw new Exception("Событие ID $event_id больше не существует");
                }
                
                if ($event_data['tickets_available'] < $item['quantity']) {
                    throw new Exception("Недостаточно билетов на: " . htmlspecialchars($item['name']));
                }
                
                $event_name = mysqli_real_escape_string($connect, $item['name']);
                $event_date = $item['event_date'];
                $venue = mysqli_real_escape_string($connect, $item['venue']);
                $quantity = (int)$item['quantity'];
                $ticket_price = (float)$item['ticket_price'];
                
                $items_query = "INSERT INTO order_items (order_id, event_id, event_name, event_date, venue, quantity, price) 
                                VALUES ($order_id, $event_id, '$event_name', '$event_date', '$venue', $quantity, $ticket_price)";
                
                if (!mysqli_query($connect, $items_query)) {
                    throw new Exception('Ошибка при добавлении товара: ' . mysqli_error($connect));
                }
                
                // Обновляем количество билетов
                $update_query = "UPDATE events SET tickets_available = tickets_available - $quantity WHERE id = $event_id";
                if (!mysqli_query($connect, $update_query)) {
                    throw new Exception('Ошибка при обновлении количества билетов');
                }
            }
            
            // Очищаем корзину
            mysqli_query($connect, "DELETE FROM cart WHERE user_id = $user_id");
            
            // Подтверждаем транзакцию
            mysqli_commit($connect);
            $success = true;
            
        } catch (Exception $e) {
            // Откатываем транзакцию при ошибке
            mysqli_rollback($connect);
            $error = $e->getMessage();
        }
    }
}
?>

<section class="checkout-page">
    <div class="container">
        <h1 class="checkout-title">Оформление заказа</h1>

        <div class="checkout-wrapper">
            <div class="checkout-form">
                <?php if ($success): ?>
                    <div class="success-message">
                        <div class="success-icon"></div>
                        <h3>Заказ успешно оформлен!</h3>
                        <p>Номер заказа: <strong><?= htmlspecialchars($order_number) ?></strong></p>
                        <div class="success-buttons">
                            <a href="index.php" class="btn-home">На главную</a>
                            <a href="profile.php" class="btn-profile">Мои заказы</a>
                        </div>
                    </div>
                <?php else: ?>
                
                <?php if ($error): ?>
                    <div class="error-message" style="color: red; padding: 10px; background: #ffeeee; border-radius: 8px; margin-bottom: 20px;">
                         <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Имя *</label>
                            <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Телефон *</label>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Способ оплаты</label>
                            <select name="payment_method">
                                <option value="card">Банковская карта</option>
                                <option value="cash">Наличные</option>
                                <option value="sbp">СБП</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="submit-order-btn">Подтвердить заказ</button>
                </form>
                
                <?php endif; ?>
            </div>

            <div class="checkout-summary">
                <h3>Ваш заказ</h3>
                <?php if (!empty($cart_items)): ?>
                    <?php foreach ($cart_items as $item): ?>
                    <div class="checkout-item">
                        <span><?= htmlspecialchars($item['name']) ?> x<?= $item['quantity'] ?></span>
                        <span><?= number_format($item['ticket_price'] * $item['quantity'], 0, '', ' ') ?> ₽</span>
                    </div>
                    <?php endforeach; ?>
                    <div class="checkout-total">
                        <strong>Итого:</strong> <?= number_format($total, 0, '', ' ') ?> ₽
                    </div>
                <?php else: ?>
                    <p>Корзина пуста</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>