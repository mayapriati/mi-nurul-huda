<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MI Nurul Huda')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --hijau: #0F6E56; --hijau-tua: #085041; }
        body { font-family: 'Segoe UI', sans-serif; }
        .navbar { background: var(--hijau) !important; }
        .navbar-brand, .nav-link { color: #fff !important; }
        .nav-link:hover { color: #9FE1CB !important; }
        .nav-link.active { border-bottom: 2px solid #fff; }
        .hero { background: var(--hijau-tua); color: #fff; padding: 60px 0; }
        .btn-hijau { background: var(--hijau); color: #fff; border: none; }
        .btn-hijau:hover { background: var(--hijau-tua); color: #fff; }
        .section-title { color: var(--hijau); border-bottom: 3px solid #9FE1CB; display: inline-block; padding-bottom: 4px; }
        .footer { background: var(--hijau-tua); color: #9FE1CB; padding: 20px 0; }
        .card { border: 0.5px solid #e0e0e0; border-radius: 10px; }
        .page-hero { background: var(--hijau); color: #fff; padding: 40px 0; }
    </style>
    @yield('style')
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('beranda') }}">
                <i class="bi bi-mortarboard-fill"></i> MI Nurul Huda
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon" style="filter:invert(1)"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('berita*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Berita</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('prestasi') ? 'active' : '' }}" href="{{ route('prestasi') }}">Prestasi</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('guru-staf') ? 'active' : '' }}" href="{{ route('guru-staf') }}">Guru & Staf</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer text-center mt-5">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} MI Nurul Huda. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('script')
</body>
</html>