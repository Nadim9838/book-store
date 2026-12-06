<footer class="footer">
    <p>&copy; {{ date('Y') }} MyBrand. All rights reserved.</p>
    <button id="scrollTopBtn">Back to Top &uarr;</button>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Mobile Navigation Toggle
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        if (menuToggle && navLinks) {
            menuToggle.addEventListener('click', function () {
                navLinks.classList.toggle('active');
            });
        }

        // Scroll to Top Button
        const scrollTopBtn = document.getElementById('scrollTopBtn');
        if (scrollTopBtn) {
            scrollTopBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // Home Page Button Interaction
        const welcomeBtn = document.getElementById('welcomeBtn');
        if (welcomeBtn) {
            welcomeBtn.addEventListener('click', function () {
                alert('Blade templates loaded successfully!');
            });
        }
    });
</script>

</body>
</html>
