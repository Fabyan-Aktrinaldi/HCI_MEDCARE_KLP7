<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCare — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/medcare.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="login-card">
        <div class="logo-circle">
            <i class="bi bi-plus-lg"></i>
        </div>
        <div class="app-title">MedCare</div>
        <div class="app-subtitle">Jagalah Kesehatan Anda Mulai Dari Sekarang</div>

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label class="form-label fw-semibold" style="font-size:13px;">Email</label>
            <div class="input-group-custom">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="form-label mb-0 fw-semibold" style="font-size:13px;">Password</label>
                <a href="#" class="forgot-link">Forgot Password?</a>
            </div>
            <div class="input-group-custom">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" placeholder="Enter your password" required>
                <i class="bi bi-eye" style="margin-left:auto; cursor:pointer;" onclick="togglePassword(this)"></i>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="register-link">
            Don't have an account? <a href="{{ route('register') }}">Register</a>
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