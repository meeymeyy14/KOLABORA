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

            <button type="button"
                    class="btn-logout"
                    onclick="document.getElementById('modal-logout').style.display='flex'">
                Keluar
            </button>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-gold">Daftar</a>
        @endauth
    </nav>
</header>

<main class="container">
    @if (session('status'))
        <div style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-size:14px;">
            {{ session('status') }}
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    © 2026 KOLABORA.
</footer>

@auth
    <div id="modal-logout"
         onclick="if (event.target === this) this.style.display='none'"
         style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;padding:16px;">
        <div style="background:#fff;color:#1f2937;padding:24px;border-radius:12px;width:100%;max-width:360px;text-align:center;box-shadow:0 10px 25px rgba(0,0,0,0.2);">
            <h3 style="margin:0 0 8px;font-size:18px;color:#0f3d2e;">Konfirmasi Keluar</h3>
            <p style="margin:0 0 20px;font-size:14px;color:#4b5563;">
                Apakah kamu yakin ingin keluar dari akun KOLABORA?
            </p>
            <div style="display:flex;gap:10px;justify-content:center;">
                <button type="button"
                        onclick="document.getElementById('modal-logout').style.display='none'"
                        style="background:#e5e7eb;color:#374151;border:none;padding:8px 16px;border-radius:6px;font-weight:600;cursor:pointer;">
                    Batal
                </button>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit"
                            style="background:#dc2626;color:#fff;border:none;padding:8px 16px;border-radius:6px;font-weight:600;cursor:pointer;">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endauth

</body>
</html>