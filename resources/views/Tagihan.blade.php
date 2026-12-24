@extends('Admin_Layout')

@section('title', 'Tagihan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Tagihan</h1>
    <a href="{{ route('admin.tagihan.tambah') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Buat Tagihan
    </a>
</div>

@if(session('sukses'))
    <div class="alert alert-success">{{ session('sukses') }}</div>
@endif

<div class="kartu p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Penghuni</th>
                    <th>Kamar</th>
                    <th>Jatuh Tempo</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                <tr>
                    <td class="fw-semibold">{{ $row->kode_invoice }}</td>
                    <td>{{ $row->nama_penghuni }}</td>
                    <td>Kamar {{ $row->nomor_kamar }}</td>
                    <td>{{ $row->tanggal_jatuh_tempo }}</td>
                    <td>Rp {{ number_format($row->jumlah_tagihan, 0, ',', '.') }}</td>
                    <td>
                        @if($row->status_bayar == 'Lunas')
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-warning text-dark">Belum Bayar</span>
                        @endif
                    </td>
                    <td class="d-flex gap-1">
                        @if($row->status_bayar != 'Lunas')
                        <form action="{{ route('admin.tagihan.lunas', $row->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-success">Tandai Lunas</button>
                        </form>
                        @endif
                        <form action="{{ route('admin.tagihan.hapus', $row->id) }}" method="POST" onsubmit="return confirm('Hapus tagihan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">Belum ada data tagihan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
