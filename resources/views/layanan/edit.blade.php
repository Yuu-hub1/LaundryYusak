@extends('layout.index')

@section('content')
    <div class="container">
        <h1>Edit Layanan</h1>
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
        <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama_layanan">Nama Layanan</label>
                <input type="text" class="form-control" id="nama_layanan" name="nama_layanan" value="{{ $layanan->nama }}" required>
            </div>
            <div class="form-group">
                <label for="harga_persatuan">Harga Persatuan</label>
                <input type="number" class="form-control" id="harga_persatuan" name="harga_persatuan" value="{{ $layanan->harga_persatuan }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection