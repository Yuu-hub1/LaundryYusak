@extends('layout.index')

@section('content')
    <div class="container">
        <h1 class="my-3">Edit Transaksi Utama</h1>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mb-3">Kembali</a>
        
        <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')
            {{-- PILIH PELANGGAN --}}
            <div class="mb-3">
                <label for="pelanggan_id" class="form-label">Pelanggan</label>
                <select class="form-control" id="pelanggan_id" name="pelanggan_id" required>
                    @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" {{ $transaksi->pelanggan_id == $pelanggan->id ? 'selected' : '' }}>
                            {{ $pelanggan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- TANGGAL MASUK --}}
            <div class="mb-3">
                <label for="tgl_masuk" class="form-label">Tanggal Masuk</label>
                <input type="date" class="form-control" id="tgl_masuk" name="tgl_masuk" value="{{ $transaksi->tgl_masuk }}" required>
            </div>

            {{-- TANGGAL Ambil --}}
            <div class="mb-3">
                <label for="tgl_ambil" class="form-label">Tanggal Ambil</label>
                <input type="date" class="form-control" id="tgl_ambil" name="tgl_ambil" value="{{ $transaksi->tgl_ambil }}" required>
            </div>

            {{-- STATUS BAYAR --}}
            <div class="mb-3">
                <label for="status_bayar" class="form-label">Status Pembayaran</label>
                <select class="form-control" id="status_bayar" name="status_bayar" required>
                    <option value="Belum Lunas" {{ $transaksi->status_bayar == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    <option value="Lunas" {{ $transaksi->status_bayar == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary mt-2">Simpan Transaksi</button>
        </form>
    </div>
@endsection