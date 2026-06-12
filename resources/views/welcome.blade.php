<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Sistem Kasir - Laundry Yusak</title>
</head>
<body class="bg-light text-dark min-vh-100 d-flex flex-column justify-content-between">
    <nav class="navbar navbar-expand bg-white border-bottom shadow-sm">
        <div class="container py-1">
            <div class="navbar-brand fw-bold text-dark d-flex align-items-center gap-2 m-0 fs-5">
                <div>
                    <span class="text-primary">LAUNDRY</span><span class="text-secondary fw-normal">.YUSAK</span>
                </div>
            </div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-1">
                    Login
                </a>
            </div>
        </div>
    </nav>
    <main class="container my-auto py-5">
        <div class="row align-items-center g-3 g-lg-5 overflow-hidden">
            <div class="col-lg-6">
                <div class="p-2 bg-white rounded-pill d-inline-flex align-items-center gap-2 border shadow-sm px-3 mb-4">
                    <span class="small fw-semibold text-secondary">Laundry Aman & Terpercaya</span>
                </div>
                
                <h1 class="display-4 fw-bold text-dark lh-sm mb-3">
                    LAUNDRY YUSAK
                </h1>
                <p class="text-muted fs-6 mb-4 col-xl-10 px-0">
                    Selamat datang di panel kendali utama. Gunakan akun anda dengan jujur dan amanah, gunakan fitur transaksi dengan benar, dan pastikan untuk selalu logout setelah selesai menggunakan sistem. Selamat bekerja dan semoga hari Anda menyenangkan!
                </p>

            </div>
            <div class="col-lg-6 col-xl-5 offset-xl-1">
                <div class="bg-white p-5 rounded-4 shadow mb-5 border border-light-subtle">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-dark mb-1">Mulai</h4>
                        <p class="text-muted small">Silahkan login untuk masuk akun anda</p>
                    </div>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg py-3 rounded-3 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
                            Masuk Ke Akun Anda
                        </a>
                    <div class="mt-4 p-3 bg-light rounded-3 border">
                        <p class="small text-muted mb-0 style" style="font-size: 12px; line-height: 1.5;">
                            <strong>Peringatan Keamanan:</strong> Jangan membagikan akun Anda kepada siapa pun. Seluruh log transaksi terikat dengan ID pengguna Anda.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </main>
    <footer class="bg-white border-top py-3">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-center text-sm-start">
            <p class="small text-muted mb-0">&copy; 2026 Laundry Yusak System. All Rights Reserved.</p>
            <p class="small text-muted mb-0">yusakcristianbudi@gmail.com</p>
        </div>
    </footer>

</body>
</html>
