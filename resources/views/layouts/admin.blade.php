<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — MI Nurul Huda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --ungu: #26215C; --ungu-mid: #534AB7; }
        body { background: #f5f5f8; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 220px; min-height: 100vh; background: var(--ungu); position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar-brand { color: #CECBF6; font-size: 14px; font-weight: 500; padding: 20px 16px 14px; border-bottom: 0.5px solid #3d3870; }
        .sidebar-brand span { display: block; font-size: 10px; color: #7F77DD; margin-top: 2px; }
        .sidebar .nav-link { color: #AFA9EC; font-size: 13px; padding: 10px 16px; display: flex; align-items: center; gap: 8px; border-left: 3px solid transparent; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: #32296e; border-left-color: #7F77DD; }
        .sidebar .nav-link i { font-size: 16px; }
        .main-content { margin-left: 220px; }
        .topbar { background: #fff; border-bottom: 0.5px solid #e0e0e0; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; }
        .topbar-title { font-size: 15px; font-weight: 500; color: var(--ungu); }
        .content-area { padding: 24px; }
        .card { border: 0.5px solid #e0e0e0; border-radius: 10px; background: #fff; }
        .btn-primary { background: var(--ungu-mid); border-color: var(--ungu-mid); }
        .btn-primary:hover { background: var(--ungu); border-color: var(--ungu); }
        .badge-baru { background: #FAEEDA; color: #633806; font-size: 10px; padding: 3px 8px; border-radius: 10px; }
        .alert-success { background: #E1F5EE; color: #085041; border-color: #9FE1CB; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-mortarboard-fill"></i> MI Nurul Huda
            <span>Panel Admin</span>
        </div>
        <nav class="mt-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="{{ route('admin.berita.index') }}" class="nav-link {{ request()->is('admin/berita*') ? 'active' : '' }}">
                <i class="bi bi-newspaper"></i> Berita
            </a>
            <a href="{{ route('admin.galeri.index') }}" class="nav-link {{ request()->is('admin/galeri*') ? 'active' : '' }}">
                <i class="bi bi-images"></i> Galeri
            </a>
            <a href="{{ route('admin.prestasi.index') }}" class="nav-link {{ request()->is('admin/prestasi*') ? 'active' : '' }}">
                <i class="bi bi-trophy"></i> Prestasi
            </a>
            <a href="{{ route('admin.guru-staf.index') }}" class="nav-link {{ request()->is('admin/guru-staf*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Guru & Staf
            </a>
            <a href="{{ route('admin.pesan.index') }}" class="nav-link {{ request()->is('admin/pesan*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Pesan
            </a>
            <a href="{{ route('admin.pengaturan.index') }}" class="nav-link {{ request()->is('admin/pengaturan*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Pengaturan
            </a>
            <hr style="border-color:#3d3870; margin: 8px 16px">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle" style="font-size:20px;color:#534AB7"></i>
                <span style="font-size:13px;color:#5F5E5A">{{ auth()->user()->name }}</span>
            </div>
        </div>
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success mb-3">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('script')
</body>
</html>