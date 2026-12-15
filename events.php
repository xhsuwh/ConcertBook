<?php
require_once 'includes/config.php';
include 'includes/header.php';

// Получаем категории для фильтра
$categories = mysqli_query($connect, "SELECT * FROM categories ORDER BY name");

// Параметры фильтрации
$category_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'date_asc';
$city = isset($_GET['city']) ? trim($_GET['city']) : '';

// Базовый запрос (без фильтра по дате, показываем все события)
$sql = "SELECT e.*, c.name as category_name 
        FROM events e 
        JOIN categories c ON e.category_id = c.id 
        WHERE 1=1";

if ($category_id > 0) {
    $sql .= " AND e.category_id = $category_id";
}
if ($search != '') {
    $search_escaped = mysqli_real_escape_string($connect, $search);
    $sql .= " AND (e.name LIKE '%$search_escaped%' OR e.artist LIKE '%$search_escaped%')";
}
if ($city != '') {
    $city_escaped = mysqli_real_escape_string($connect, $city);
    $sql .= " AND e.city = '$city_escaped'";
}

// Сортировка
switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY e.price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY e.price DESC";
        break;
    case 'date_asc':
    default:
        $sql .= " ORDER BY e.event_date ASC";
        break;
}

$events = mysqli_query($connect, $sql);

// Города для фильтра
$cities_result = mysqli_query($connect, "SELECT DISTINCT city FROM events ORDER BY city");
$cities = [];
while ($row = mysqli_fetch_assoc($cities_result)) {
    $cities[] = $row['city'];
}
?>

<section class="catalog-page">
    <div class="container">
        <h1 class="catalog-title">ВСЕ СОБЫТИЯ</h1>
        <p class="catalog-subtitle">Выберите мероприятие и купите билеты онлайн</p>

        <div class="catalog-wrapper">
            <!-- Фильтры -->
            <div class="filter-sidebar">
                <div class="filter-section">
                    <div class="filter-title">Поиск</div>
                    <form method="GET" class="search-form">
                        <input type="text" name="search" placeholder="Поиск по названию или артисту" value="<?= htmlspecialchars($search) ?>">
                        <button type="submit"></button>
                    </form>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Категории</div>
                    <ul class="filter-list">
                        <li><a href="?cat=0&sort=<?= $sort ?>&city=<?= urlencode($city) ?>&search=<?= urlencode($search) ?>" class="filter-btn <?= $category_id == 0 ? 'active' : '' ?>">Все события</a></li>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                        <li>
                            <a href="?cat=<?= $cat['id'] ?>&sort=<?= $sort ?>&city=<?= urlencode($city) ?>&search=<?= urlencode($search) ?>" 
                               class="filter-btn <?= $category_id == $cat['id'] ? 'active' : '' ?>">
                                <?= htmlspecialchars($cat['name']) ?>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Город</div>
                    <ul class="filter-list">
                        <li><a href="?cat=<?= $category_id ?>&sort=<?= $sort ?>&city=&search=<?= urlencode($search) ?>" class="filter-btn <?= $city == '' ? 'active' : '' ?>">Все города</a></li>
                        <?php foreach($cities as $c): ?>
                        <li>
                            <a href="?cat=<?= $category_id ?>&sort=<?= $sort ?>&city=<?= urlencode($c) ?>&search=<?= urlencode($search) ?>" 
                               class="filter-btn <?= $city == $c ? 'active' : '' ?>">
                                <?= htmlspecialchars($c) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="filter-section">
                    <div class="filter-title">Сортировка</div>
                    <div class="sort-buttons">
                        <a href="?cat=<?= $category_id ?>&sort=date_asc&city=<?= urlencode($city) ?>&search=<?= urlencode($search) ?>" 
                           class="sort-label <?= $sort == 'date_asc' ? 'active' : '' ?>">По дате (сначала ближайшие)</a>
                        <a href="?cat=<?= $category_id ?>&sort=price_asc&city=<?= urlencode($city) ?>&search=<?= urlencode($search) ?>" 
                           class="sort-label <?= $sort == 'price_asc' ? 'active' : '' ?>">Цена ↑ (дешевле)</a>
                        <a href="?cat=<?= $category_id ?>&sort=price_desc&city=<?= urlencode($city) ?>&search=<?= urlencode($search) ?>" 
                           class="sort-label <?= $sort == 'price_desc' ? 'active' : '' ?>">Цена ↓ (дороже)</a>
                    </div>
                </div>
            </div>

            <!-- Результаты -->
            <div class="events-area">
                <?php if ($search != ''): ?>
                    <div class="search-result-info">
                        Найдено событий: <?= mysqli_num_rows($events) ?> | Поиск: "<?= htmlspecialchars($search) ?>"
                        <a href="events.php" class="search-clear">✕ Очистить поиск</a>
                    </div>
                <?php endif; ?>

                <div class="events-container">
                    <?php if (mysqli_num_rows($events) == 0): ?>
                        <div class="no-results">
                            <p>По вашему запросу ничего не найдено</p>
                            <a href="events.php" class="reset-btn">Сбросить фильтры</a>
                        </div>
                    <?php else: ?>
                        <?php while($event = mysqli_fetch_assoc($events)): ?>
                        <div class="event-card">
                            <div class="event-img">
                                <!-- ПУТЬ К КАРТИНКЕ -->
                                <img src="assets/<?= $event['image'] ?>" alt="<?= htmlspecialchars($event['name']) ?>">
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
                                    <?= number_format($event['price'], 0, '', ' ') ?> ₽
                                </div>
                                <?php if($event['tickets_available'] > 0): ?>
                                    <a href="event.php?id=<?= $event['id'] ?>" class="event-btn">Купить билет</a>
                                <?php else: ?>
                                    <button class="event-btn sold-out" disabled>Билетов нет</button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>