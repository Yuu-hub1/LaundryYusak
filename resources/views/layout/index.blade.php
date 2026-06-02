<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laundry App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<div class="flex-grow-1">
    <!-- Menggunakan flex-wrap agar menu otomatis turun ke bawah jika layar terlalu sempit -->
    <nav class="navbar navbar-dark bg-primary py-2">
        <div class="container d-flex flex-wrap justify-content-between align-items-center">
            <a class="navbar-brand me-3" href="#">Laundry Yusak</a>

            <!-- Menggunakan navbar-nav standar tanpa collapse dan tanpa hamburger menu -->
            <ul class="navbar-nav d-flex flex-row flex-wrap gap-2 gap-sm-3 ms-auto mb-0 ps-0">
                <li class="nav-item">
                    <a class="nav-link text-white p-1" href="/">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white p-1" href="/pelanggan">Pelanggan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white p-1" href="/layanan">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white p-1" href="/transaksi">Transaksi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white p-1" href="/detail-transaksi">Detail</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container my-4">
        @yield('content')
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-auto">
    <p class="mb-0">© 2026 LaundryApp - Aplikasi Laundry Yusak</p>
</footer>
</body>
</html>