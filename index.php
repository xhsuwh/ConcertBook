<?php
require_once 'includes/config.php';
include 'includes/header.php';

// Получаем избранные события
$featured = mysqli_query($connect, "SELECT e.*, c.name as category_name 
    FROM events e 
    JOIN categories c ON e.category_id = c.id 
    WHERE e.is_featured = 1 
    ORDER BY e.event_date 
    LIMIT 6");

// Получаем события со скидкой (акции)
$promo = mysqli_query($connect, "SELECT e.*, c.name as category_name 
    FROM events e 
    JOIN categories c ON e.category_id = c.id 
    WHERE e.old_price IS NOT NULL AND e.old_price > e.price
    ORDER BY e.event_date 
    LIMIT 4");
?>

<!-- СЛАЙДЕР -->
<section class="css-only-slider">
    <div class="css-only-container">
        <input type="radio" name="css-slider" id="css-slide1" checked>
        <input type="radio" name="css-slider" id="css-slide2">
        <input type="radio" name="css-slider" id="css-slide3">
        
        <div class="css-only-slides">
            <div class="css-only-slide" style="background-image: url('assets/img/s2.jpg');">
                <div class="css-only-content">
                    <h1>БИЛЕТЫ НА <span>КОНЦЕРТЫ</span></h1>
                    <p>Тысячи мероприятий по всей России</p>
                    <a href="events.php" class="css-only-btn">ВЫБРАТЬ СОБЫТИЕ</a>
                </div>
            </div>
            <div class="css-only-slide" style="background-image: url('assets/img/s1.jpg');">
                <div class="css-only-content">
                    <h1>ЖИВЫЕ <span>ВЫСТУПЛЕНИЯ</span></h1>
                    <p>Эмоции на всю жизнь</p>
                    <a href="events.php" class="css-only-btn">СМОТРЕТЬ АФИШУ</a>
                </div>
            </div>
            <div class="css-only-slide" style="background-image: url('assets/img/s3.jpg');">
                <div class="css-only-content">
                    <h1>ЛУЧШИЕ <span>ФЕСТИВАЛИ</span></h1>
                    <p>Музыка под открытым небом</p>
                    <a href="events.php" class="css-only-btn">ЗАБРОНИРОВАТЬ</a>
                </div>
            </div>
        </div>
        
        <div class="css-only-nav">
            <label for="css-slide1" class="css-only-dot"></label>
            <label for="css-slide2" class="css-only-dot"></label>
            <label for="css-slide3" class="css-only-dot"></label>
        </div>
    </div>
</section>

<section class="featured">
    <div class="container">
        <h2>ПОПУЛЯРНЫЕ <span>СОБЫТИЯ</span></h2>
        <p class="section-subtitle">Самые ожидаемые концерты этого сезона</p>
        
        <div class="events-grid">
            <?php while($event = mysqli_fetch_assoc($featured)): ?>
            <div class="event-card">
                <div class="event-img">
                    <img src="assets/<?= $event['image'] ?>" alt="<?= htmlspecialchars($event['name']) ?>">
                    <?php if($event['old_price']): ?>
                        <div class="event-badge">-<?= round((1 - $event['price']/$event['old_price'])*100) ?>%</div>
                    <?php endif; ?>
                    <div class="event-date-badge">
                        <?= date('d.m', strtotime($event['event_date'])) ?>
                    </div>
                </div>
                <div class="event-info">
                    <span class="event-category"><?= htmlspecialchars($event['category_name']) ?></span>
                    <h3><?= htmlspecialchars($event['name']) ?></h3>
                    <p class="event-artist"><?= htmlspecialchars($event['artist']) ?></p>
                    <p class="event-venue"> <?= htmlspecialchars($event['venue']) ?>, <?= htmlspecialchars($event['city']) ?></p>
                    <div class="event-price">
                        от <?= number_format($event['price'], 0, '', ' ') ?> ₽
                        <?php if($event['old_price']): ?>
                            <span class="old-price"><?= number_format($event['old_price'], 0, '', ' ') ?> ₽</span>
                        <?php endif; ?>
                    </div>
                    <?php if($event['tickets_available'] > 0): ?>
                        <a href="event.php?id=<?= $event['id'] ?>" class="event-btn">Купить билет</a>
                    <?php else: ?>
                        <button class="event-btn sold-out" disabled>Билетов нет</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- АКЦИИ И СКИДКИ -->
<section class="promo-section">
    <div class="container">
        <h2>АКЦИИ И <span>СКИДКИ</span></h2>
        <p class="section-subtitle">Специальные предложения для вас</p>
        
        <div class="promo-grid">
            <?php if (mysqli_num_rows($promo) > 0): ?>
                <?php while($event = mysqli_fetch_assoc($promo)): ?>
                <div class="promo-card">
                    <div class="promo-img">
                        <img src="assets/<?= $event['image'] ?>" alt="<?= htmlspecialchars($event['name']) ?>">
                        <?php if($event['old_price']): ?>
                            <div class="promo-badge">-<?= round((1 - $event['price']/$event['old_price'])*100) ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="promo-info">
                        <span class="promo-category"><?= htmlspecialchars($event['category_name']) ?></span>
                        <h3><?= htmlspecialchars($event['name']) ?></h3>
                        <p class="promo-artist"><?= htmlspecialchars($event['artist']) ?></p>
                        <p class="promo-venue"> <?= htmlspecialchars($event['venue']) ?>, <?= htmlspecialchars($event['city']) ?></p>
                        <div class="promo-price">
                            <span class="current-price"><?= number_format($event['price'], 0, '', ' ') ?> ₽</span>
                            <?php if($event['old_price']): ?>
                                <span class="old-price"><?= number_format($event['old_price'], 0, '', ' ') ?> ₽</span>
                            <?php endif; ?>
                        </div>
                        <a href="event.php?id=<?= $event['id'] ?>" class="promo-btn">Купить билет</a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="promo-empty">
                    <p>Сейчас нет активных акций</p>
                    <p>Следите за обновлениями!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>