<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@if (isset($title)) {{ $title }} @else {{ 'Nadim Ahmad' }} @endif</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ url('/home') }}" class="brand">Nadim Ahmad</a>
    <button class="menu-toggle" id="menuToggle" aria-label="Toggle Navigation">&#9776;</button>
    <ul class="nav-links" id="navLinks">
        <li><a href="{{ route('include.home') }}">Home</a></li>
        <li><a href="{{ route('include.about') }}">About</a></li>
        <li><a href="#">Products</a></li>
        <li><a href="{{ route('include.contact') }}">Contact</a></li>
    </ul>
</header>
