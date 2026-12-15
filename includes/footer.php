<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>ConcertBook</h3>
                <p>Билеты на лучшие концерты и события. Быстро, удобно, безопасно.</p>
            </div>
            <div class="footer-col">
                <h4>Навигация</h4>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="events.php">События</a></li>
                    <li><a href="about.php">О нас</a></li>
                    <li><a href="contacts.php">Контакты</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Контакты</h4>
                <ul>
                    <li>📞 +7 (800) 555-35-35</li>
                    <li>✉️ info@concertbook.ru</li>
                    <li>📍 г. Москва, ул. Тверская, 15</li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Режим работы</h4>
                <ul>
                    <li>Ежедневно: 09:00 - 21:00</li>
                    <li>Онлайн-бронирование: 24/7</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 ConcertBook. Все права защищены.</p>
        </div>
    </div>
</footer>

<a href="#" class="scroll-top">↑</a>

<script>
    let btn = document.querySelector('.scroll-top');
    window.onscroll = function() {
        btn.style.display = window.scrollY > 300 ? 'flex' : 'none';
    };
    btn.onclick = function() {
        window.scrollTo({top: 0, behavior: 'smooth'});
        return false;
    };
</script>

</body>
</html>