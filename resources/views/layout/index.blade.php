<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry App - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-light bg-white border-bottom shadow-sm d-md-none px-3 fixed-top">
    <div class="container-fluid">
        <button class="btn btn-outline-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile">
            <i class="bi bi-list fs-4"></i>
        </button>
        <span class="navbar-brand mb-0 h5 text-primary">YUSAK LAUNDRY</span>
    </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMobile">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title text-primary">YUSAK LAUNDRY</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0 d-flex flex-column justify-content-between">
        <div>
            <div class="p-3 border-bottom">
            </div>
            <ul class="nav flex-column p-2 gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-house-door me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pelanggan*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('pelanggan.index') }}">
                        <i class="bi bi-people me-2"></i> Pelanggan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('layanan*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('layanan.index') }}">
                        <i class="bi bi-tags me-2"></i> Layanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('transaksi*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('transaksi.index') }}">
                        <i class="bi bi-receipt me-2"></i> Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('detail-transaksi*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('detail-transaksi.index') }}">
                        <i class="bi bi-list-ul me-2"></i> Detail Transaksi
                    </a>
                </li>
                @if(session('hakAkses') == 'admin')
                <li class="nav-item">
                    <hr class="my-2">
                    <a class="nav-link {{ request()->routeIs('users*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-person-badge me-2"></i> Kelola Akun
                    </a>
                </li>
                @endif
            </ul>
        </div>
        <div class="p-3 border-top mt-auto">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm w-100">Keluar</button>
            </form>
            <small class="text-muted d-block text-center mt-2">© 2026 LaundryApp</small>
        </div>
    </div>
</div>


<div class="d-flex">
    
    <div class="bg-white border-end d-none d-md-flex flex-column justify-content-between p-3" style="width: 260px; min-width: 260px; min-height: 100vh; position: sticky; top: 0;">
        <div>
            <div class="py-2 mb-4 border-bottom">
                <span class="fs-5 fw-bold text-primary">YUSAK LAUNDRY</span>
            </div>
            
            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-house-door me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pelanggan*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('pelanggan.index') }}">
                        <i class="bi bi-people me-2"></i> Pelanggan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('layanan*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('layanan.index') }}">
                        <i class="bi bi-tags me-2"></i> Layanan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('transaksi*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('transaksi.index') }}">
                        <i class="bi bi-receipt me-2"></i> Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('detail-transaksi*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('detail-transaksi.index') }}">
                        <i class="bi bi-list-ul me-2"></i> Detail Transaksi
                    </a>
                </li>
                @if(session('hakAkses') == 'admin')
                <li class="nav-item mt-3">
                    <hr>
                    <a class="nav-link {{ request()->routeIs('users*') ? 'bg-primary text-white' : 'text-secondary' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-person-badge me-2"></i> Kelola Akun
                    </a>
                </li>
                @endif
            </ul>
        </div>

        <div class="pt-3 border-top">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger btn-sm w-100">Keluar</button>
            </form>
            <small class="text-muted d-block text-center mt-2">© 2026 LaundryApp</small>
        </div>
    </div>

    <div class="flex-grow-1 d-flex flex-column min-vh-100 pt-5 pt-md-0 w-100 overflow-x-hidden">
        <nav class="navbar bg-white border-bottom shadow-sm py-2 px-4 d-none d-md-flex">
            <div class="ms-auto">
                <span class="text-muted">
                     {{ session('nama') }}
                </span>
            </div>
        </nav>
        
        <main class="p-3 p-md-4 w-100">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>