<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nadim Ahmad-@yield('title', 'Nadim Ahmad')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('style')
</head>
<body>

<header class="navbar">
    <a href="{{ url('/home') }}" class="brand">Nadim Ahmad</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle Navigation">&#9776;</button>
    <ul class="nav-links" id="navLinks">
        @section('navbar')
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('about') }}">About</a></li>
          <li><a href="#">Contact</a></li>
        @show
        
    </ul>
</header>

<main>
    @hasSection('content')
      @yield('content')
    @else
      <h1>No Content Found...</h1>
    @endif
</main>

<footer class="footer">
    <p>&copy; {{ date('Y') }} MyBrand. All rights reserved.</p>
    <button id="scrollTopBtn">Back to Top &uarr;</button>
</footer>
@stack('script')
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
