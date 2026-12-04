<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Safira Kusuma Garden') · Safira Kusuma Garden</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/garden.css'])
</head>

<body>
<header class="site-header">
    <a class="brand" href="{{ route('home') }}">
        <span class="brand-mark">✿</span>
        <span><strong>Safira Kusuma Garden</strong><small>A little escape, a lot of happiness.</small></span>
    </a>
    <button class="nav-toggle" onclick="document.querySelector('.nav-links').classList.toggle('open')" aria-label="Buka menu">☰</button>
    <nav class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('menu.index') }}">Menu</a>
        <a href="{{ route('about') }}">Tentang Kami</a>
        <a href="{{ route('contact') }}">Hubungi Kami</a>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="nav-logout">@csrf<button type="submit">Keluar</button></form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
        @endauth
    </nav>
</header>

<main>
    @if(session('success')) <div class="flash success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="flash error">{{ session('error') }}</div> @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div><strong>Safira Kusuma Garden</strong><p>Tempat kecil untuk jeda, menikmati rasa, dan berbagi cerita.</p></div>
    <div class="footer-links"><a href="{{ route('menu.index') }}">Lihat Menu</a><a href="{{ route('contact') }}">Kontak</a></div>
    <small>© {{ date('Y') }} Safira Kusuma Garden. Dibuat dengan hangat.</small>
</footer>
</body>
</html>
