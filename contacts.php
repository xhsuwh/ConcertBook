<?php
require_once 'includes/config.php';
include 'includes/header.php';

$message_sent = false;
$message_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $message_error = 'Заполните все обязательные поля';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_error = 'Неверный формат email';
    } else {
        $query = "INSERT INTO messages (name, email, phone, subject, message) 
                  VALUES ('$name', '$email', '$phone', '$subject', '$message')";
        
        if (mysqli_query($connect, $query)) {
            $message_sent = true;
        } else {
            $message_error = 'Ошибка при отправке сообщения';
        }
    }
}
?>

<section class="contacts-page">
    <div class="container">
        <h1 class="contacts-title">КОНТАКТЫ</h1>

        <div class="contacts-map-full">
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2244.123456789!2d37.6085!3d55.7645!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x46b54a5c8c8c8c8c%3A0x7e5a8e8b8b8b8b8b!2z0KLQstC10YDRgdC60LDRjyDRg9C7LiwgMTU!5e0!3m2!1sru!2sru!4v1700000000000!5m2!1sru!2sru" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <p class="map-caption">г. Москва, ул. Тверская, 15</p>
        </div>

        <div class="contacts-grid">
            <div class="contact-card">
                <h3> Адрес</h3>
                <p>г. Москва, ул. Тверская, 15</p>
                <p>БЦ "Тверской", офис 507</p>
            </div>
            <div class="contact-card">
                <h3> Телефон</h3>
                <p>+7 (800) 555-35-35</p>
                <p>+7 (495) 678-90-12</p>
            </div>
            <div class="contact-card">
                <h3> Email</h3>
                <p>info@concertbook.ru</p>
                <p>support@concertbook.ru</p>
            </div>
        </div>

        <div class="contacts-bottom">
            <div class="worktime-card">
                <h3>Режим работы</h3>
                <p><span>Понедельник - Пятница</span> 09:00 - 21:00</p>
                <p><span>Суббота - Воскресенье</span> 10:00 - 20:00</p>
                <p class="worktime-note">Онлайн-бронирование: круглосуточно</p>
            </div>
            <div class="form-card">
                <h3>Написать нам</h3>
                
                <?php if ($message_sent): ?>
                    <div class="success-msg">Сообщение отправлено! Мы свяжемся с вами в ближайшее время.</div>
                <?php endif; ?>
                
                <?php if ($message_error): ?>
                    <div class="error-msg"> <?= $message_error ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="form-row">
                        <input type="text" name="name" placeholder="Имя *" required>
                        <input type="email" name="email" placeholder="Email *" required>
                    </div>
                    <div class="form-row">
                        <input type="text" name="phone" placeholder="Телефон">
                        <input type="text" name="subject" placeholder="Тема *" required>
                    </div>
                    <textarea name="message" rows="4" placeholder="Сообщение *" required></textarea>
                    <button type="submit" class="submit-btn">Отправить сообщение</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>