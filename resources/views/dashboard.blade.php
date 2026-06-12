@extends('layout.index')

@section('content')
<div class="container py-2">
    <div class="p-4 bg-primary-subtle rounded-4 mb-5 border border-primary border-opacity-10 shadow-sm">
        <div class="row align-items-center g-3">
            <div class="col-md-8 text-center text-md-start">
                <h4 class="fw-bold text-primary-emphasis mb-1">Selamat Datang, Yusak Laundry!</h4>
                <p class="text-secondary small mb-0">Sistem operasional siap digunakan. Silakan kelola transaksi dan data pelanggan hari ini melalui panel kontrol.</p>
            </div>
        </div>
    </div>
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
        <h5 class="fw-bold text-dark mb-1">Aksi Pintas Cepat Kasir</h5>
        <p class="text-muted small mb-4">Akses langsung ke formulir pembuatan data tanpa perlu membuka menu sidebar</p>
        
        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Registrasi Member</h6>
                        <small class="text-muted" style="font-size: 11px;">Input data pelanggan baru</small>
                    </div>
                    <a href="{{ route('pelanggan.create') }}" class="btn btn-sm btn-primary rounded-2 px-3 fw-semibold">Buka</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Buat Nota Baru</h6>
                        <small class="text-muted" style="font-size: 11px;">Input timbangan/kilogram masuk</small>
                    </div>
                    <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-primary rounded-2 px-3 fw-semibold">Buka</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Rincian Layanan</h6>
                        <small class="text-muted" style="font-size: 11px;">Isi item & subtotal transaksi</small>
                    </div>
                    <a href="{{ route('detail-transaksi.create') }}" class="btn btn-sm btn-primary rounded-2 px-3 fw-semibold">Buka</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
