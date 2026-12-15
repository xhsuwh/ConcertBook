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