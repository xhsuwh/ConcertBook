<?php
require_once 'includes/config.php';
session_start();

// Очищаем корзину текущего пользователя
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    mysqli_query($connect, "DELETE FROM cart WHERE user_id = $user_id");
    echo "Корзина очищена! <a href='cart.php'>Вернуться в корзину</a>";
} else {
    // Если нет сессии - очищаем всё
    mysqli_query($connect, "TRUNCATE TABLE cart");
    echo "Вся корзина очищена! <a href='cart.php'>Вернуться в корзину</a>";
}
?>