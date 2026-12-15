<?php
require_once 'includes/config.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT e.*, c.name as category_name 
          FROM events e 
          JOIN categories c ON e.category_id = c.id 
          WHERE e.id = $id";
$result = mysqli_query($connect, $query);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    header('Location: events.php');
    exit;
}

// Обработка добавления в корзину
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart']) && isset($_SESSION['user_id'])) {
    $quantity = (int)$_POST['quantity'];
    $event_id = (int)$id; // Используем ID из GET
    
    // ===== ПРОВЕРКА: существует ли событие =====
    $check_event = mysqli_query($connect, "SELECT id, tickets_available, price FROM events WHERE id = $event_id");
    $event_data = mysqli_fetch_assoc($check_event);
    
    if (!$event_data) {
        // Событие не найдено — перенаправляем на список
        header('Location: events.php');
        exit;
    }
    
    if ($quantity > 0 && $quantity <= $event_data['tickets_available']) {
        $user_id = $_SESSION['user_id'];
        $ticket_price = $event_data['price'];
        
        // Проверяем, есть ли уже в корзине
        $check = mysqli_query($connect, "SELECT * FROM cart WHERE user_id = $user_id AND event_id = $event_id");
        
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($connect, "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND event_id = $event_id");
        } else {
            mysqli_query($connect, "INSERT INTO cart (user_id, event_id, quantity, ticket_price) VALUES ($user_id, $event_id, $quantity, $ticket_price)");
        }
        
        header('Location: cart.php');
        exit;
    }
}
?>

<section class="event-page">
    <div class="container">
        <div class="event-wrapper">
            <div class="event-photo">
                <img src="assets/<?= $event['image'] ?>" alt="<?= htmlspecialchars($event['name']) ?>">
            </div>
            <div class="event-info">
                <h1 class="event-name"><?= htmlspecialchars($event['name']) ?></h1>
                <div class="event-artist-main"><?= htmlspecialchars($event['artist']) ?></div>
                
                <div class="event-details">
                    <div class="detail-item">
                        <span class="detail-icon">Дата: </span>
                        <span><?= date('d.m.Y H:i', strtotime($event['event_date'])) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon">Место проведения: </span>
                        <span><?= htmlspecialchars($event['venue']) ?>, <?= htmlspecialchars($event['city']) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon">Адрес: </span>
                        <span><?= htmlspecialchars($event['address']) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon">Продолжительность: </span>
                        <span><?= $event['duration'] ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-icon"></span>
                        <span>Возрастное ограничение: <?= $event['age_limit'] ?></span>
                    </div>
                </div>

                <div class="event-price-block">
                    <div class="current-price"><?= number_format($event['price'], 0, '', ' ') ?> ₽</div>
                    <?php if($event['old_price']): ?>
                        <div class="old-price"><?= number_format($event['old_price'], 0, '', ' ') ?> ₽</div>
                    <?php endif; ?>
                </div>

                <div class="event-tickets">
                    <span class="tickets-available">Осталось билетов: <?= $event['tickets_available'] ?></span>
                </div>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($event['tickets_available'] > 0): ?>
                        <form method="POST" class="add-to-cart-form">
                            <div class="quantity-selector">
                                <span>Количество билетов:</span>
                                <input type="number" name="quantity" value="1" min="1" max="<?= $event['tickets_available'] ?>">
                            </div>
                            <button type="submit" name="add_to_cart" class="add-to-cart-btn">В корзину</button>
                        </form>
                    <?php else: ?>
                        <button class="sold-out-btn" disabled>Билетов нет</button>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="login-to-buy">
                        <p>Для покупки билетов <a href="login.php?redirect=event.php?id=<?= $id ?>">войдите</a> или <a href="register.php">зарегистрируйтесь</a></p>
                    </div>
                <?php endif; ?>

                <a href="events.php" class="back-link">← Вернуться к списку событий</a>
            </div>
        </div>

        <div class="event-description">
            <h2>Описание мероприятия</h2>
            <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>