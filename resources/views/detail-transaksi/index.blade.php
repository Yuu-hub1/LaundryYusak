@extends('layout.index')

@section('content')
<div class="container py-4">
    <div class="row align-items-center g-3 mb-4">
        <div class="col-md-6 text-center text-md-start">
            <h3 class="text-dark m-0 d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                Detail Transaksi
            </h3>
            <p class="text-muted small mb-0">Kelola rincian item layanan, kuantitas, dan subtotal nota pelanggan</p>
        </div>
        <div class="col-md-6 text-center text-md-end">
            <a href="{{ route('detail-transaksi.create') }}" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm border-0">
                Tambah Detail Transaksi
            </a>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success bg-primary-subtle border-0 shadow-sm rounded-3 d-flex align-items-center gap-3 mb-4" role="alert">
            <div>
                <strong class="d-block">Pemberitahuan Sistem</strong>
                <span class="small text-secondary">{{ session('success') }}</span>
            </div>
        </div>
    @endif
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-white border-bottom border-primary border-opacity-10 text-secondary">
                    <tr class="small text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.5px;">
                        <th class="py-3 text-center text-primary" style="width: 70px;">No</th>
                        <th class="py-3">Pelanggan / Transaksi</th>
                        <th class="py-3">Layanan</th>
                        <th class="py-3 text-center" style="width: 100px;">Qty</th>
                        <th class="py-3">Subtotal</th>
                        <th class="py-3 text-center" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($detail_transaksis as $index => $detail)
                        <tr>
                            <td class="text-center px-4 text-muted small fw-medium">
                                {{ $index + 1 }}
                            </td>
                            <td>
                                <span class="text-muted small fw-semibold text-dark">
                                    {{ $detail->transaksi?->pelanggan?->nama ?? 'Umum/Tanpa Nama' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $detail->layanan?->nama_layanan ?? '-' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="text-muted small font-monospace">{{ $detail->qty }}</span>
                            </td>
                            <td>
                                <span class="text-muted small fw-medium text-dark">
                                    Rp {{ $detail->subtotal }}
                                </span>
                            </td>
                            <td class="px-4 text-center">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('detail-transaksi.edit', $detail->id) }}" class="btn btn-light text-primary btn-sm px-2.5 rounded-2 border border-primary-subtle shadow-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('detail-transaksi.destroy', $detail->id) }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light text-danger btn-sm px-2.5 rounded-2 border border-danger-subtle shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus detail transaksi ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 bg-white text-muted">
                                <h6 class="fw-bold text-dark mb-1">Database Kosong</h6>
                                <p class="small text-muted mb-0">Belum ada rincian detail transaksi yang diinput ke dalam sistem.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
