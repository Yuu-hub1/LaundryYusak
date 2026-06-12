@extends('layout.index')

@section('content')
<div class="container py-4">
    <div class="row align-items-center g-3 mb-4">
        <div class="col-md-6 text-center text-md-start">
            <h3 class="text-dark m-0 d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                Edit Detail Transaksi
            </h3>
            <p class="text-muted small mb-0">Perbarui rincian item layanan, kuantitas, dan subtotal nota pelanggan</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
            <a href="{{ route('detail-transaksi.index') }}" class="btn btn-light text-primary btn-sm px-2.5 rounded-2 border border-primary-subtle shadow-sm">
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
            <form action="{{ route('detail-transaksi.update', $detailTransaksi->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="transaksi_id" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Transaksi</label>
                    <select class="form-select border-light-subtle text-muted small py-2 rounded-3 bg-light" id="transaksi_id" name="transaksi_id" required>
                        @foreach($transaksis as $transaksi)
                            <option value="{{ $transaksi->id }}" {{ $detailTransaksi->transaksi_id == $transaksi->id ? 'selected' : '' }}>
                                {{ $transaksi->pelanggan->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="layanan_id" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Layanan</label>
                    <select class="form-select border-light-subtle text-muted small py-2 rounded-3 bg-light" id="layanan_id" name="layanan_id" required>
                        @foreach($layanans as $layanan)
                            <option value="{{ $layanan->id }}" {{ $detailTransaksi->layanan_id == $layanan->id ? 'selected' : '' }}>
                                {{ $layanan->nama_layanan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label for="qty" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Qty</label>
                    <input type="number" class="form-control border-light-subtle text-muted small py-2 rounded-3 bg-light" id="qty" name="qty" value="{{ $detailTransaksi->qty }}" required>
                </div>
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm border-0">
                    Simpan Transaksi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
