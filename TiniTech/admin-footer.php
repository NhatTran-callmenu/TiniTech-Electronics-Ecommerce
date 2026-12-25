</main>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    const toggle = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function setMenu(open) {
        sidebar.classList.toggle('open', open);
        overlay.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
    }

    toggle.addEventListener('click', function () {
        setMenu(!sidebar.classList.contains('open'));
    });
    overlay.addEventListener('click', function () {
        setMenu(false);
    });
})();
</script>
</body>
</html>
