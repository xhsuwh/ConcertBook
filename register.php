<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/config.php';
    
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    if (empty($name) || empty($email) || empty($login) || empty($password)) {
        $error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Неверный формат email';
    } elseif (strlen($password) < 4) {
        $error = 'Пароль должен быть не менее 4 символов';
    } elseif ($password !== $password_confirm) {
        $error = 'Пароли не совпадают';
    } else {
        $check = mysqli_query($connect, "SELECT id FROM users WHERE email = '$email' OR login = '$login'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Пользователь с таким email или логином уже существует';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "INSERT INTO users (name, email, phone, login, password) 
                      VALUES ('$name', '$email', '$phone', '$login', '$hashed_password')";
            
            if (mysqli_query($connect, $query)) {
                $_SESSION['user_id'] = mysqli_insert_id($connect);
                $_SESSION['user_name'] = $name;
                $_SESSION['user_login'] = $login;
                $_SESSION['user_email'] = $email;
                
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                header('Location: ' . $redirect);
                exit;
            } else {
                $error = 'Ошибка при регистрации';
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-wrapper">
            <h1 class="auth-title">Регистрация</h1>

            <?php if ($error): ?>
                <div class="auth-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label>Имя *</label>
                    <input type="text" name="name" required placeholder="Иван Иванов">
                </div>
                
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required placeholder="ivan@example.com">
                </div>
                
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="text" name="phone" placeholder="+7 (999) 123-45-67">
                </div>
                
                <div class="form-group">
                    <label>Логин *</label>
                    <input type="text" name="login" required placeholder="ivan123">
                </div>
                
                <div class="form-group">
                    <label>Пароль *</label>
                    <input type="password" name="password" required placeholder="Минимум 4 символа">
                </div>
                
                <div class="form-group">
                    <label>Подтверждение пароля *</label>
                    <input type="password" name="password_confirm" required placeholder="Повторите пароль">
                </div>
                
                <button type="submit" class="auth-btn">Зарегистрироваться</button>
            </form>

            <div class="auth-links">
                <p>Уже есть аккаунт? <a href="login.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>">Войти</a></p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>