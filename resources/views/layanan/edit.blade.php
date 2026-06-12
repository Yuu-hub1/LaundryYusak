@extends('layout.index')

@section('content')
<div class="container py-4">
    <div class="row align-items-center g-3 mb-4">
        <div class="col-md-6 text-center text-md-start">
            <h3 class="text-dark m-0 d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                Edit Layanan
            </h3>
            <p class="text-muted small mb-0">Perbarui informasi jenis layanan laundry dan penyesuaian tarif harga</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
            <!-- Tombol Kembali Sesuai Desain Final -->
            <a href="{{ route('layanan.index') }}" class="btn btn-light text-primary btn-sm px-2.5 rounded-2 border border-primary-subtle shadow-sm">
                Kembali
            </a>
        </div>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger bg-danger-subtle border-0 shadow-sm rounded-3 p-3 mb-4" role="alert">
            <ul class="small text-secondary mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4">
            <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama_layanan" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Nama Layanan</label>
                    <input type="text" class="form-control border-light-subtle text-muted small py-2 rounded-3 bg-light" id="nama_layanan" name="nama_layanan" value="{{ $layanan->nama_layanan }}" required>
                </div>
                <div class="mb-4">
                    <label for="harga_persatuan" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Harga Persatuan</label>
                    <div class="input-group">
                        <span class="input-group-text border-light-subtle bg-light text-muted small fw-bold">Rp</span>
                        <input type="number" class="form-control border-light-subtle text-muted small py-2 rounded-end-3 bg-light" id="harga_persatuan" name="harga_persatuan" value="{{ $layanan->harga_persatuan }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm border-0">
                    Simpan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
