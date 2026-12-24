@extends('Admin_Layout')

@section('title', 'Laporan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Laporan Keuangan</h1>
    <button onclick="window.print()" class="btn btn-outline-primary">
        <i class="bi bi-printer me-1"></i> Cetak Laporan
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="kartu p-4">
            <h6 class="text-secondary mb-1">Total Pemasukan (Lunas)</h6>
            <div class="h3 fw-bold text-success mb-0">Rp {{ number_format($totalLunas, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="kartu p-4">
            <h6 class="text-secondary mb-1">Total Belum Dibayar</h6>
            <div class="h3 fw-bold text-warning mb-0">Rp {{ number_format($totalBelum, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="kartu p-4">
    <h2 class="h5 fw-bold mb-3">Riwayat Pembayaran</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Penghuni</th>
                    <th>Kamar</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tanggal Lunas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                <tr>
                    <td>{{ $r->kode_invoice }}</td>
                    <td>{{ $r->nama_penghuni }}</td>
                    <td>Kamar {{ $r->nomor_kamar }}</td>
                    <td>Rp {{ number_format($r->jumlah_tagihan, 0, ',', '.') }}</td>
                    <td>
                        @if($r->status_bayar == 'Lunas')
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Bayar</span>
                        @endif
                    </td>
                    <td>{{ $r->tanggal_lunas ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">Belum ada riwayat transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
