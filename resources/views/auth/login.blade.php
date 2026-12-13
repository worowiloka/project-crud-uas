<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; min-height: 100vh;
               background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 55%, #818cf8 100%);
               display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .login-card { width: 100%; max-width: 410px; border: 0; border-radius: 18px; box-shadow: 0 20px 50px rgba(0,0,0,.3); }
        .icon-circle { width: 64px; height: 64px; border-radius: 50%; background: #e0e7ff; color: #4338ca;
                       display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; }
    </style>
</head>
<body>
<div class="card login-card">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="icon-circle mb-3"><i class="bi bi-journal-bookmark-fill"></i></div>
            <h4 class="fw-bold mb-0">Login Admin</h4>
            <small class="text-muted">Perpustakaan Digital</small>
        </div>

        <form action="{{ route('login.process') }}" method="POST" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" autofocus
                       class="form-control @error('username') is-invalid @enderror" placeholder="Masukkan username">
                @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-primary w-100 py-2">Login</button>
        </form>
        <div class="text-center mt-3"><a href="{{ route('home') }}" class="small text-decoration-none">&larr; Kembali ke beranda</a></div>
    </div>
</div>
</body>
</html>
