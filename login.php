<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'includes/config.php';
    
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    
    if (empty($login) || empty($password)) {
        $error = 'Заполните все поля';
    } else {
        $result = mysqli_query($connect, "SELECT * FROM users WHERE login = '$login' OR email = '$login'");
        $user = mysqli_fetch_assoc($result);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_phone'] = $user['phone'];
            
            $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Неверный логин или пароль';
        }
    }
}

include 'includes/header.php';
?>

<section class="auth-page">
    <div class="container">
        <div class="auth-wrapper">
            <h1 class="auth-title">Вход</h1>

            <?php if ($error): ?>
                <div class="auth-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label>Логин или Email</label>
                    <input type="text" name="login" required placeholder="Введите логин или email">
                </div>
                
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" required placeholder="••••••">
                </div>
                
                <button type="submit" class="auth-btn">Войти</button>
            </form>

            <div class="auth-links">
                <p>Нет аккаунта? <a href="register.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>">Зарегистрироваться</a></p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>