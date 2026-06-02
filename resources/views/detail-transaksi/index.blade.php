@extends('layout.index')

@section('content')
    <div class="container">
        <h1 class="my-3">Detail Transaksi</h1>
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <a href="{{ route('detail-transaksi.create') }}" class="btn btn-success mb-3">Tambah Detail Transaksi</a>
        
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Transaksi</th>
                    <th>Layanan</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($detail_transaksis as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $detail->transaksi?->pelanggan?->nama }}</td>
                        <td>{{ $detail->layanan?->nama_layanan }}</td>
                        <td>{{ $detail->qty }}</td>
                        <td>{{ $detail->subtotal }}</td>
                        <td>
                            <a href="{{ route('detail-transaksi.edit', $detail->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('detail-transaksi.destroy', $detail->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus detail transaksi ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection