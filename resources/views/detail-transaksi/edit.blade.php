@extends('layout.index')

@section('content')
    <div class="container">
        <h1 class="my-3">Edit Detail Transaksi</h1>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <a href="{{ route('detail-transaksi.index') }}" class="btn btn-secondary mb-3">Kembali</a>
        
        <form action="{{ route('detail-transaksi.update', $detailTransaksi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="transaksi_id" class="form-label">Transaksi</label>
                <select class="form-control" id="transaksi_id" name="transaksi_id" required>
                    @foreach($transaksis as $transaksi)
                        <option value="{{ $transaksi->id }}" {{ $detailTransaksi->transaksi_id == $transaksi->id ? 'selected' : '' }}>
                            {{ $transaksi->pelanggan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="layanan_id" class="form-label">Layanan</label>
                <select class="form-control" id="layanan_id" name="layanan_id" required>
                    @foreach($layanans as $layanan)
                        <option value="{{ $layanan->id }}" {{ $detailTransaksi->layanan_id == $layanan->id ? 'selected' : '' }}>
                            {{ $layanan->nama_layanan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="qty" class="form-label">Qty</label>
                <input type="number" class="form-control" id="qty" name="qty" value="{{ $detailTransaksi->qty }}" required>
            </div>
            
            <button type="submit" class="btn btn-primary mt-2">Simpan Transaksi</button>
        </form>
    </div>
@endsection