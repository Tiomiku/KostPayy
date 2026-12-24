@extends('Admin_Layout')

@section('title', 'Penyewaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Penyewaan</h1>
    <a href="{{ route('admin.penyewaan.tambah') }}" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Tambah Penyewaan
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
                    <th>Penghuni</th>
                    <th>Kamar</th>
                    <th>Jenis Sewa</th>
                    <th>Periode</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $row)
                <tr>
                    <td>{{ $row->nama_penghuni }}</td>
                    <td>Kamar {{ $row->nomor_kamar }}</td>
                    <td>{{ $row->jenis_sewa }}</td>
                    <td>{{ $row->tanggal_mulai }} s/d {{ $row->tanggal_selesai }}</td>
                    <td>Rp {{ number_format($row->harga_sewa, 0, ',', '.') }}</td>
                    <td><span class="badge bg-success">{{ $row->status_sewa }}</span></td>
                    <td>
                        <form action="{{ route('admin.penyewaan.hapus', $row->id) }}" method="POST" onsubmit="return confirm('Hapus data penyewaan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-secondary py-4">Belum ada data penyewaan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
