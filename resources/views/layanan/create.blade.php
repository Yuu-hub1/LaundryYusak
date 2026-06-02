@extends('layout.index')

@section('content')
    <div class="container">
        <h1>Tambah Layanan</h1>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <a href="{{ route('layanan.index') }}" class="btn btn-success">Kembali</a>
        <form action="{{ route('layanan.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama_layanan">Nama Layanan</label>
                <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" required>
            </div>
            <div class="form-group">
                <label for="harga_persatuan">Harga Persatuan</label>
                <input type="number" class="form-control" id="harga_persatuan" name="harga_persatuan" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection