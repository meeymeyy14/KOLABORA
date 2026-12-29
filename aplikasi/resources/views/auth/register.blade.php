<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | KOLABORA</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="register-page">

<div class="register-container">

    <a href="{{ route('login') }}" class="back-link">
        ← Kembali ke Login
    </a>

    <div class="register-heading">
        <div class="brand-icon">K</div>
        <h2>KOLABORA</h2>
    </div>

    <div class="register-title">
        <span class="welcome">BUAT AKUN BARU</span>
        <h1>Daftar Akun</h1>

        <p class="subtitle">
            Lengkapi data berikut untuk mulai menyewa peralatan.
        </p>
    </div>

    <form>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text"
                placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email"
                placeholder="nama@email.com" required>
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input type="tel"
                placeholder="08xxxxxxxxxx" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea placeholder="Masukkan alamat lengkap" required></textarea>
        </div>

        <div class="form-group">
            <label>Password</label>

            <div class="password-wrapper">
                <input type="password"
                    id="register_password"
                    placeholder="Buat password" required>

                <button type="button"
                    class="toggle-password"
                    onclick="togglePassword('register_password', this)">
                    <svg viewBox="0 0 24 24">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>

            <div class="password-wrapper">
                <input type="password"
                    id="confirm_password"
                    placeholder="Ulangi password" required>

                <button type="button"
                    class="toggle-password"
                    onclick="togglePassword('confirm_password', this)">
                    <svg viewBox="0 0 24 24">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-primary">
            Buat Akun
        </button>
    </form>

    <div class="register-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk sekarang</a>
    </div>

    <div class="register-footer">
        © 2026 KOLABORA.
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