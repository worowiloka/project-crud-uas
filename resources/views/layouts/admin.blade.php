<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6fb; }
        .navbar-admin { background: linear-gradient(90deg, #1e1b4b, #4338ca); }
        .card { border: 0; border-radius: 14px; box-shadow: 0 2px 14px rgba(30, 27, 75, .08); }
        .thumb { width: 48px; height: 64px; object-fit: cover; border-radius: 6px; }
        .thumb-empty { width: 48px; height: 64px; border-radius: 6px; background: #e0e7ff; color: #6366f1;
                       display: inline-flex; align-items: center; justify-content: center; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark navbar-admin shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('buku.index') }}">
            <i class="bi bi-journal-bookmark-fill me-1"></i> Admin Perpustakaan
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}" href="{{ route('buku.index') }}">Data Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}" target="_blank">Lihat Website</a></li>
            </ul>
            <span class="navbar-text me-3"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>

<footer class="text-center text-muted small pb-4">&copy; {{ date('Y') }} Rekayasa Web | Sistem Informasi UNPAM</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body>
</html>
