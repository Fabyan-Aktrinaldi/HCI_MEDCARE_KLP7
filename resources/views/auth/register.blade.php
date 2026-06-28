<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCare — Daftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/medcare.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="login-card" style="max-width: 440px;">

        <div class="logo-circle">
            <i class="bi bi-plus-lg"></i>
        </div>
        <div class="app-title">MedCare</div>
        <div class="app-subtitle">Daftar untuk mulai menggunakan MedCare</div>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label class="form-label fw-semibold" style="font-size:13px;">Nama Lengkap</label>
            <div class="input-group-custom">
                <i class="bi bi-person"></i>
                <input type="text" name="name" placeholder="Nama lengkap" value="{{ old('name') }}" required>
            </div>

            <label class="form-label fw-semibold" style="font-size:13px;">Email</label>
            <div class="input-group-custom">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" placeholder="contoh@email.com" value="{{ old('email') }}" required>
            </div>

            <label class="form-label fw-semibold" style="font-size:13px;">Nomor HP</label>
            <div class="input-group-custom">
                <i class="bi bi-telephone"></i>
                <input type="text" name="phone" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
            </div>

            <label class="form-label fw-semibold" style="font-size:13px;">Password</label>
            <div class="input-group-custom">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" placeholder="Min. 6 karakter" required>
                <i class="bi bi-eye" style="margin-left:auto; cursor:pointer;" onclick="togglePassword(this)"></i>
            </div>

            <label class="form-label fw-semibold" style="font-size:13px;">Konfirmasi Password</label>
            <div class="input-group-custom">
                <i class="bi bi-lock-fill"></i>
                <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                <i class="bi bi-eye" style="margin-left:auto; cursor:pointer;" onclick="togglePassword(this)"></i>
            </div>

            <button type="submit" class="btn-login">Daftar Sekarang</button>
        </form>

        <div class="register-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>

    <script>
        function togglePassword(icon) {
            const input = icon.closest('.input-group-custom').querySelector('input');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>