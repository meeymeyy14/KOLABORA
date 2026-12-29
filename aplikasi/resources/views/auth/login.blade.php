<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | KOLABORA</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-container">

    <div class="auth-image">
        <div class="brand">
            <div class="brand-icon">K</div>
            <h2>KOLABORA</h2>
        </div>

        <div class="image-content">
            <span class="tagline">RENT • CREATE • GROW</span>

            <h1>Wujudkan Peluang Besar Bersama KOLABORA.</h1>

            <p>
                Temukan berbagai peralatan produktif untuk mendukung
                usaha dan pekerjaanmu.
            </p>
        </div>

        <div class="image-footer">
            © 2026 KOLABORA.
        </div>
    </div>

    <div class="auth-form">
        <div class="form-content">

            <span class="welcome">SELAMAT DATANG KEMBALI</span>

            <h1>Masuk ke Akun</h1>

            <p class="subtitle">
                Silakan masukkan email dan password akun Anda.
            </p>

            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="login_password"
                            placeholder="Masukkan password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('login_password', this)"
                            aria-label="Tampilkan password"
                        >
                            <svg viewBox="0 0 24 24">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    Masuk ke Akun
                </button>
            </form>

            <div class="register-link">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

        </div>
    </div>

</div>

<script>
function togglePassword(id, button) {
    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";
        button.classList.add("active");
    } else {
        input.type = "password";
        button.classList.remove("active");
    }
}
</script>

</body>
</html>