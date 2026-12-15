<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'concert_booking_db';

$connect = mysqli_connect($host, $user, $password, $database);

if (!$connect) {
    die('Ошибка подключения: ' . mysqli_connect_error());
}

mysqli_set_charset($connect, 'utf8mb4');

session_start();

// Функции для работы с корзиной
function getCartItems($user_id) {
    global $connect;
    $query = "SELECT c.*, e.name, e.image, e.event_date, e.venue, e.city 
              FROM cart c 
              JOIN events e ON c.event_id = e.id 
              WHERE c.user_id = $user_id";
    $result = mysqli_query($connect, $query);
    $items = [];
    $total = 0;
    while ($item = mysqli_fetch_assoc($result)) {
        $items[] = $item;
        $total += $item['ticket_price'] * $item['quantity'];
    }
    return ['items' => $items, 'total' => $total];
}

function getCartCount($user_id) {
    global $connect;
    $result = mysqli_query($connect, "SELECT SUM(quantity) as count FROM cart WHERE user_id = $user_id");
    $data = mysqli_fetch_assoc($result);
    return $data['count'] ?? 0;
}
?>