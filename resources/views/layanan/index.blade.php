@extends('layout.index')

@section('content')
    <div class="container">
        <h1>Layanan</h1>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <a href="{{ route('layanan.create') }}" class="btn btn-success mb-3">Tambah Layanan</a>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Harga Persatuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($layanan as $index => $layanan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $layanan->nama_layanan }}</td>
                        <td>{{ $layanan->harga_persatuan }}</td>
                        <td>
                            <a href="{{ route('layanan.edit', $layanan->id) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('layanan.destroy', $layanan->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus layanan ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection