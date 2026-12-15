<?php
require_once '../includes/config.php';
include 'header.php';

// Получаем категории
$categories = mysqli_query($connect, "SELECT * FROM categories ORDER BY name");

// Создаём папку для изображений
$img_dir = '../assets/img/';
if (!file_exists($img_dir)) {
    mkdir($img_dir, 0777, true);
}

// Добавление события
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $artist = mysqli_real_escape_string($connect, $_POST['artist']);
    $venue = mysqli_real_escape_string($connect, $_POST['venue']);
    $city = mysqli_real_escape_string($connect, $_POST['city']);
    $address = mysqli_real_escape_string($connect, $_POST['address']);
    $event_date = mysqli_real_escape_string($connect, $_POST['event_date']);
    $price = (int)$_POST['price'];
    $old_price = !empty($_POST['old_price']) ? (int)$_POST['old_price'] : null;
    $tickets_total = (int)$_POST['tickets_total'];
    $tickets_available = $tickets_total;
    $description = mysqli_real_escape_string($connect, $_POST['description']);
    $duration = mysqli_real_escape_string($connect, $_POST['duration']);
    $age_limit = mysqli_real_escape_string($connect, $_POST['age_limit']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    $image = 'img/default.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $filename = time() . '_' . rand(1000, 9999) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $img_dir . $filename)) {
                $image = 'img/' . $filename;
            }
        }
    }
    
    $old_price_sql = is_null($old_price) ? 'NULL' : $old_price;
    
    $query = "INSERT INTO events (name, category_id, artist, venue, city, address, event_date, price, old_price, tickets_total, tickets_available, image, description, duration, age_limit, is_featured) 
              VALUES ('$name', $category_id, '$artist', '$venue', '$city', '$address', '$event_date', $price, $old_price_sql, $tickets_total, $tickets_available, '$image', '$description', '$duration', '$age_limit', $is_featured)";
    
    if (mysqli_query($connect, $query)) {
        header('Location: events.php?msg=added');
        exit;
    } else {
        $error = "Ошибка: " . mysqli_error($connect);
    }
}

// Удаление события
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $img_result = mysqli_query($connect, "SELECT image FROM events WHERE id = $id");
    $img_row = mysqli_fetch_assoc($img_result);
    if ($img_row && $img_row['image'] != 'img/default.jpg') {
        $file_to_delete = '../assets/' . $img_row['image'];
        if (file_exists($file_to_delete)) {
            unlink($file_to_delete);
        }
    }
    mysqli_query($connect, "DELETE FROM events WHERE id = $id");
    header('Location: events.php?msg=deleted');
    exit;
}

// Редактирование события
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $category_id = (int)$_POST['category_id'];
    $artist = mysqli_real_escape_string($connect, $_POST['artist']);
    $venue = mysqli_real_escape_string($connect, $_POST['venue']);
    $city = mysqli_real_escape_string($connect, $_POST['city']);
    $address = mysqli_real_escape_string($connect, $_POST['address']);
    $event_date = mysqli_real_escape_string($connect, $_POST['event_date']);
    $price = (int)$_POST['price'];
    $old_price = !empty($_POST['old_price']) ? (int)$_POST['old_price'] : null;
    $tickets_total = (int)$_POST['tickets_total'];
    $description = mysqli_real_escape_string($connect, $_POST['description']);
    $duration = mysqli_real_escape_string($connect, $_POST['duration']);
    $age_limit = mysqli_real_escape_string($connect, $_POST['age_limit']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    $current = mysqli_fetch_assoc(mysqli_query($connect, "SELECT tickets_available, tickets_total FROM events WHERE id = $id"));
    if ($current) {
        $sold = $current['tickets_total'] - $current['tickets_available'];
        $tickets_available = $tickets_total - $sold;
        if ($tickets_available < 0) $tickets_available = 0;
    } else {
        $tickets_available = $tickets_total;
    }
    
    $old_price_sql = is_null($old_price) ? 'NULL' : $old_price;
    
    $image_update = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $old_img = mysqli_fetch_assoc(mysqli_query($connect, "SELECT image FROM events WHERE id = $id"));
            if ($old_img && $old_img['image'] != 'img/default.jpg') {
                $old_file = '../assets/' . $old_img['image'];
                if (file_exists($old_file)) {
                    unlink($old_file);
                }
            }
            $filename = time() . '_' . rand(1000, 9999) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $img_dir . $filename)) {
                $image_update = ", image='img/$filename'";
            }
        }
    }
    
    $query = "UPDATE events SET 
              name='$name', 
              category_id=$category_id, 
              artist='$artist', 
              venue='$venue', 
              city='$city', 
              address='$address', 
              event_date='$event_date', 
              price=$price, 
              old_price=$old_price_sql, 
              tickets_total=$tickets_total, 
              tickets_available=$tickets_available, 
              description='$description', 
              duration='$duration', 
              age_limit='$age_limit', 
              is_featured=$is_featured 
              $image_update 
              WHERE id=$id";
    
    if (mysqli_query($connect, $query)) {
        header('Location: events.php?msg=updated');
        exit;
    } else {
        $error = "Ошибка: " . mysqli_error($connect);
    }
}

$events = mysqli_query($connect, "SELECT e.*, c.name as category_name FROM events e LEFT JOIN categories c ON e.category_id = c.id ORDER BY e.id DESC");

// Получаем данные для редактирования
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;
if ($edit_id > 0) {
    $edit_result = mysqli_query($connect, "SELECT * FROM events WHERE id = $edit_id");
    $edit_data = mysqli_fetch_assoc($edit_result);
}
?>

<div class="admin-page">
    <div class="container">
        <h1 class="admin-title">Управление событиями</h1>
        
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert-success">
                <?php 
                if ($_GET['msg'] == 'added') echo '✅ Событие добавлено!';
                elseif ($_GET['msg'] == 'updated') echo '✅ Событие обновлено!';
                elseif ($_GET['msg'] == 'deleted') echo '✅ Событие удалено!';
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert-error">❌ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <div class="admin-actions">
            <a href="?add_form=1" class="add-btn">+ Добавить событие</a>
            <a href="index.php" class="admin-btn" style="background: #999;">← Назад</a>
        </div>
        
        <!-- Форма добавления -->
        <?php if (isset($_GET['add_form'])): ?>
        <div class="form-box">
            <h2>➕ Добавить событие</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Название события" required>
                <select name="category_id" required>
                    <option value="">-- Выберите категорию --</option>
                    <?php mysqli_data_seek($categories, 0); while($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endwhile; ?>
                </select>
                <input type="text" name="artist" placeholder="Артист" required>
                <input type="text" name="venue" placeholder="Площадка" required>
                <input type="text" name="city" placeholder="Город" required>
                <input type="text" name="address" placeholder="Адрес" required>
                <input type="datetime-local" name="event_date" required>
                <input type="number" name="price" placeholder="Цена" required>
                <input type="number" name="old_price" placeholder="Старая цена">
                <input type="number" name="tickets_total" placeholder="Всего билетов" required>
                <input type="text" name="duration" placeholder="Длительность" value="120 мин">
                <input type="text" name="age_limit" placeholder="Возрастное ограничение" value="6+">
                <textarea name="description" placeholder="Описание" rows="4"></textarea>
                <label>
                    <input type="checkbox" name="is_featured"> Показывать на главной
                </label>
                <div class="file-input">
                    <label>📷 Изображение:</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <button type="submit" name="add" class="submit-btn">💾 Добавить</button>
                <a href="events.php" class="cancel-btn">Отмена</a>
            </form>
        </div>
        <?php endif; ?>
        
        <!-- Форма редактирования -->
        <?php if ($edit_data): ?>
        <div class="form-box">
            <h2>✏️ Редактировать событие</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <input type="text" name="name" value="<?= htmlspecialchars($edit_data['name']) ?>" required>
                <select name="category_id" required>
                    <option value="">-- Выберите категорию --</option>
                    <?php mysqli_data_seek($categories, 0); while($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $edit_data['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <input type="text" name="artist" value="<?= htmlspecialchars($edit_data['artist']) ?>" required>
                <input type="text" name="venue" value="<?= htmlspecialchars($edit_data['venue']) ?>" required>
                <input type="text" name="city" value="<?= htmlspecialchars($edit_data['city']) ?>" required>
                <input type="text" name="address" value="<?= htmlspecialchars($edit_data['address']) ?>" required>
                <input type="datetime-local" name="event_date" value="<?= date('Y-m-d\TH:i', strtotime($edit_data['event_date'])) ?>" required>
                <input type="number" name="price" value="<?= $edit_data['price'] ?>" required>
                <input type="number" name="old_price" value="<?= $edit_data['old_price'] ?: '' ?>">
                <input type="number" name="tickets_total" value="<?= $edit_data['tickets_total'] ?>" required>
                <input type="text" name="duration" value="<?= htmlspecialchars($edit_data['duration']) ?>">
                <input type="text" name="age_limit" value="<?= htmlspecialchars($edit_data['age_limit']) ?>">
                <textarea name="description" rows="4"><?= htmlspecialchars($edit_data['description']) ?></textarea>
                <label>
                    <input type="checkbox" name="is_featured" <?= $edit_data['is_featured'] ? 'checked' : '' ?>> Показывать на главной
                </label>
                <div class="file-input">
                    <label>📷 Новое изображение (оставьте пустым, чтобы не менять):</label>
                    <input type="file" name="image" accept="image/*">
                </div>
                <button type="submit" name="edit" class="submit-btn">💾 Сохранить</button>
                <a href="events.php" class="cancel-btn">Отмена</a>
            </form>
        </div>
        <?php endif; ?>
        
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Фото</th>
                        <th>Название</th>
                        <th>Артист</th>
                        <th>Дата</th>
                        <th>Цена</th>
                        <th>Билеты</th>
                        <th>На главной</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($events) > 0): ?>
                        <?php while($event = mysqli_fetch_assoc($events)): ?>
                        <tr>
                            <td><?= $event['id'] ?></td>
                            <td>
                                <?php 
                                $img_path = '../assets/' . $event['image'];
                                if (file_exists($img_path) && $event['image'] != 'img/default.jpg') {
                                    echo '<img src="../assets/' . $event['image'] . '" class="admin-img">';
                                } else {
                                    echo '<div class="no-img">📷 нет фото</div>';
                                }
                                ?>
                            </td>
                            <td><?= htmlspecialchars($event['name']) ?></td>
                            <td><?= htmlspecialchars($event['artist']) ?></td>
                            <td><?= date('d.m.Y H:i', strtotime($event['event_date'])) ?></td>
                            <td><?= number_format($event['price'], 0, '', ' ') ?> ₽</td>
                            <td><?= $event['tickets_available'] ?>/<?= $event['tickets_total'] ?></td>
                            <td><?= $event['is_featured'] ? '✅' : '❌' ?></td>
                            <td>
                                <a href="?edit=<?= $event['id'] ?>" class="edit-btn">Ред.</a>
                                <a href="?delete=<?= $event['id'] ?>" class="delete-btn" onclick="return confirm('Удалить событие?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">Нет событий. Добавьте первое!</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .form-box {
        background: #fff;
        padding: 25px;
        border-radius: 16px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .form-box h2 {
        margin-bottom: 15px;
        font-size: 20px;
    }
    .form-box input,
    .form-box select,
    .form-box textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        box-sizing: border-box;
    }
    .form-box textarea {
        resize: vertical;
        min-height: 100px;
    }
    .form-box label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 10px 0;
        cursor: pointer;
    }
    .form-box label input[type="checkbox"] {
        width: auto;
        margin-bottom: 0;
    }
    .file-input {
        margin: 15px 0;
    }
    .file-input label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }
    .form-box .submit-btn {
        background: #28a745;
        color: #fff;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        margin-top: 10px;
    }
    .form-box .submit-btn:hover {
        background: #218838;
    }
    .form-box .cancel-btn {
        background: #6c757d;
        color: #fff;
        padding: 10px 25px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        margin-left: 10px;
        font-size: 14px;
    }
    .form-box .cancel-btn:hover {
        background: #5a6268;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #c3e6cb;
    }
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 12px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }
    .no-img {
        width: 50px;
        height: 50px;
        background: #2a2a2a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        border-radius: 8px;
    }
    .admin-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
    }
</style>

<?php include 'footer.php'; ?>