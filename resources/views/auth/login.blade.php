<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMAN 1 KONOHA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('CSS/login.css') }}">
</head>

<body>

    <div class="login-wrapper">

        <div class="hero-text">
            <h1>SMAN1KONOHA</h1>
            <p class="subtitle">selamat datang di sistem informasi sekolah kami, silakan login untuk melanjutkan.</p>
            <div class="footer-copy">© 2026 SMAN 1 KONOHA. All Rights Reserved.</div>
        </div>

        <div class="card-login shadow-lg p-4">
            <h3 class="mb-4 text-center">Silakan login</h3>

            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ url('/login') }}" method="POST" id="loginForm">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" 
                           placeholder="Masukkan Username" value="{{ old('username') }}" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Password" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary w-100" id="loginBtn">
                        <span id="btnText">Login</span>
                        <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        const btnText = document.getElementById('btnText');
        const loadingSpinner = document.getElementById('loadingSpinner');

        loginForm.addEventListener('submit', function() {
            // Menonaktifkan tombol agar tidak bisa diklik berkali-kali
            loginBtn.disabled = true;
            // Mengganti teks tombol
            btnText.innerText = ' Memproses...';
            // Menampilkan spinner
            loadingSpinner.classList.remove('d-none');
        });
    </script>
</body>
</html>