@extends('layout.index')

@section('content')
<div class="container py-4">
    <div class="row align-items-center g-3 mb-4">
        <div class="col-md-6 text-center text-md-start">
            <h3 class="text-dark m-0 d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                Edit Transaksi Utama
            </h3>
            <p class="text-muted small mb-0">Perbarui data nota masuk, estimasi pengambilan, dan status pembayaran</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
            <a href="{{ route('transaksi.index') }}" class="btn btn-light text-primary btn-sm px-2.5 rounded-2 border border-primary-subtle shadow-sm">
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
            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="pelanggan_id" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Pelanggan</label>
                    <select class="form-select border-light-subtle text-muted small py-2 rounded-3 bg-light" id="pelanggan_id" name="pelanggan_id" required>
                        @foreach($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}" {{ $transaksi->pelanggan_id == $pelanggan->id ? 'selected' : '' }}>
                                {{ $pelanggan->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tgl_masuk" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Tanggal Masuk</label>
                    <input type="date" class="form-control border-light-subtle text-muted small py-2 rounded-3 bg-light" id="tgl_masuk" name="tgl_masuk" value="{{ $transaksi->tgl_masuk }}" required>
                </div>
                <div class="mb-3">
                    <label for="tgl_ambil" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Tanggal Ambil</label>
                    <input type="date" class="form-control border-light-subtle text-muted small py-2 rounded-3 bg-light" id="tgl_ambil" name="tgl_ambil" value="{{ $transaksi->tgl_ambil }}" required>
                </div>
                <div class="mb-4">
                    <label for="status_bayar" class="form-label text-secondary small fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Status Pembayaran</label>
                    <select class="form-select border-light-subtle text-muted small py-2 rounded-3 bg-light" id="status_bayar" name="status_bayar" required>
                        <option value="Belum Lunas" {{ $transaksi->status_bayar == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                        <option value="Lunas" {{ $transaksi->status_bayar == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm border-0">
                    Simpan Transaksi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
