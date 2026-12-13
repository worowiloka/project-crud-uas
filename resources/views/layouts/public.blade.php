<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; color: #1f2937; }
        .navbar-pub { background: rgba(30, 27, 75, .96); }
        .page-head { background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%); color: #fff; padding: 3rem 0; }
        .hero { background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 60%, #818cf8 100%); color: #fff; padding: 5rem 0 6rem; }
        .search-box { max-width: 560px; }
        .stat-card { margin-top: -3rem; }
        .stat-card .card { border: 0; border-radius: 16px; box-shadow: 0 8px 30px rgba(30,27,75,.12); }
        .book-card { border: 0; border-radius: 14px; overflow: hidden; box-shadow: 0 2px 14px rgba(30,27,75,.08);
                     transition: transform .2s, box-shadow .2s; height: 100%; }
        .book-card:hover { transform: translateY(-6px); box-shadow: 0 12px 28px rgba(30,27,75,.18); }
        .cover { width: 100%; aspect-ratio: 3/4; object-fit: cover; background: #e0e7ff; }
        .cover-empty { width: 100%; aspect-ratio: 3/4; display: flex; align-items: center; justify-content: center;
                       background: linear-gradient(160deg, #e0e7ff, #c7d2fe); color: #6366f1; font-size: 3.5rem; }
        .badge-year { background: #eef2ff; color: #4338ca; font-weight: 500; }
        footer { background: #1e1b4b; color: #c7d2fe; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark navbar-pub sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-journal-bookmark-fill me-1"></i> Perpustakaan Digital</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('koleksi.*') ? 'active' : '' }}" href="{{ route('koleksi.index') }}">Koleksi</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
                <li class="nav-item">
                    @auth
                        <a class="btn btn-light btn-sm px-3" href="{{ route('buku.index') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    @else
                        <a class="btn btn-light btn-sm px-3" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

@yield('content')

<footer class="py-4 mt-5 text-center small">
    &copy; {{ date('Y') }} Perpustakaan Digital &middot; Ujian Akhir Semester Rekayasa Web &middot; Sistem Informasi UNPAM
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
