<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KOLABORA')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<header class="navbar">
    <a href="{{ route('beranda') }}" class="nav-brand">
        <div class="brand-icon">K</div>
        <span>KOLABORA</span>
    </a>

    <nav class="nav-links">
        <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>

        @auth
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('*.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('profil') }}" class="{{ request()->routeIs('profil*') ? 'active' : '' }}">Profil</a>

            <span class="nav-user">{{ auth()->user()->nama }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-gold">Daftar</a>
        @endauth
    </nav>
</header>

<main class="container">
    @yield('content')
</main>

<footer class="footer">
    © 2026 KOLABORA.
</footer>

</body>
</html>