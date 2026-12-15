<?php
require_once '../includes/config.php';
include 'header.php';

// Добавление категории
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    
    if (empty($name)) {
        $error = 'Введите название категории';
    } else {
        // Генерируем slug из названия
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        // Убираем лишние дефисы
        $slug = trim($slug, '-');
        
        // Проверяем, есть ли уже такая категория
        $check = mysqli_query($connect, "SELECT id FROM categories WHERE name = '$name' OR slug = '$slug'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Категория с таким названием уже существует';
        } else {
            $query = "INSERT INTO categories (name, slug) VALUES ('$name', '$slug')";
            if (mysqli_query($connect, $query)) {
                header('Location: categories.php?msg=added');
                exit;
            } else {
                $error = "Ошибка БД: " . mysqli_error($connect);
            }
        }
    }
}

// Удаление категории
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Проверяем, есть ли события в этой категории
    $check = mysqli_query($connect, "SELECT id FROM events WHERE category_id = $id LIMIT 1");
    if (mysqli_num_rows($check) > 0) {
        $error = 'Нельзя удалить категорию, в которой есть события';
    } else {
        mysqli_query($connect, "DELETE FROM categories WHERE id = $id");
        header('Location: categories.php?msg=deleted');
        exit;
    }
}

// Редактирование категории
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $name = mysqli_real_escape_string($connect, trim($_POST['name']));
    
    if (empty($name)) {
        $error = 'Введите название категории';
    } else {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $slug = trim($slug, '-');
        
        // Проверяем, нет ли другой категории с таким же именем
        $check = mysqli_query($connect, "SELECT id FROM categories WHERE (name = '$name' OR slug = '$slug') AND id != $id");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Категория с таким названием уже существует';
        } else {
            $query = "UPDATE categories SET name='$name', slug='$slug' WHERE id=$id";
            if (mysqli_query($connect, $query)) {
                header('Location: categories.php?msg=updated');
                exit;
            } else {
                $error = "Ошибка БД: " . mysqli_error($connect);
            }
        }
    }
}

$categories = mysqli_query($connect, "SELECT * FROM categories ORDER BY id");

// Получаем данные для редактирования
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;
if ($edit_id > 0) {
    $edit_result = mysqli_query($connect, "SELECT * FROM categories WHERE id = $edit_id");
    $edit_data = mysqli_fetch_assoc($edit_result);
}
?>

<div class="admin-page">
    <div class="container">
        <h1 class="admin-title">Управление категориями</h1>
        
        <?php if (isset($_GET['msg'])): ?>
            <div class="alert-success">
                <?php 
                if ($_GET['msg'] == 'added') echo ' Категория добавлена!';
                elseif ($_GET['msg'] == 'updated') echo ' Категория обновлена!';
                elseif ($_GET['msg'] == 'deleted') echo ' Категория удалена!';
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert-error"> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <div class="admin-actions">
            <a href="?add_form=1" class="add-btn">+ Добавить категорию</a>
            <a href="index.php" class="admin-btn" style="background: #999;">← Назад</a>
        </div>
        
        <!-- Форма добавления -->
        <?php if (isset($_GET['add_form'])): ?>
        <div class="form-box">
            <h2>➕ Добавить категорию</h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Название категории" required>
                <button type="submit" name="add" class="submit-btn">Добавить</button>
                <a href="categories.php" class="cancel-btn">Отмена</a>
            </form>
        </div>
        <?php endif; ?>
        
        <!-- Форма редактирования -->
        <?php if ($edit_data): ?>
        <div class="form-box">
            <h2> Редактировать категорию</h2>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
                <input type="text" name="name" value="<?= htmlspecialchars($edit_data['name']) ?>" required>
                <button type="submit" name="edit" class="submit-btn">Сохранить</button>
                <a href="categories.php" class="cancel-btn">Отмена</a>
            </form>
        </div>
        <?php endif; ?>
        
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Название</th><th>Slug</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($categories) > 0): ?>
                        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                        <tr>
                            <td><?= $cat['id'] ?></td>
                            <td><?= htmlspecialchars($cat['name']) ?></td>
                            <td><?= $cat['slug'] ?></td>
                            <td>
                                <a href="?edit=<?= $cat['id'] ?>" class="edit-btn">Ред.</a>
                                <a href="?delete=<?= $cat['id'] ?>" class="delete-btn" onclick="return confirm('Удалить категорию?')">Удалить</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center; padding:30px;">Нет категорий. Добавьте первую!</td></tr>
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
        border: 1px solid #e8ecf1;
    }
    .form-box h2 {
        margin-bottom: 15px;
        font-size: 20px;
        color: #1a1a2e;
    }
    .form-box input,
    .form-box select,
    .form-box textarea {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        box-sizing: border-box;
    }
    .form-box input:focus {
        outline: none;
        border-color: #ff3b30;
        box-shadow: 0 0 0 3px rgba(255, 59, 48, 0.1);
    }
    .form-box .submit-btn {
        background: #ff3b30;
        color: #fff;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        transition: 0.3s;
    }
    .form-box .submit-btn:hover {
        background: #cc2b21;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 59, 48, 0.3);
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
        transition: 0.3s;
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
    .edit-btn {
        background: #ff3b30;
        color: #fff;
        border: none;
        padding: 5px 14px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        font-size: 13px;
        transition: 0.3s;
    }
    .edit-btn:hover {
        background: #cc2b21;
    }
    .delete-btn {
        background: #dc3545;
        color: #fff;
        border: none;
        padding: 5px 14px;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        font-size: 13px;
    }
    .delete-btn:hover {
        background: #c82333;
    }
    .admin-btn {
        background: #1a1a2e;
        color: #fff;
        padding: 8px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
        transition: 0.3s;
    }
    .admin-btn:hover {
        background: #ff3b30;
    }
    .add-btn {
        background: #ff3b30;
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        text-decoration: none;
        display: inline-block;
        font-size: 14px;
        transition: 0.3s;
    }
    .add-btn:hover {
        background: #cc2b21;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 59, 48, 0.3);
    }
</style>

<?php include 'footer.php'; ?>