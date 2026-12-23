@extends('Admin_Layout')

@section('title', 'Penghuni')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 fw-bold mb-0">Penghuni</h1>
    <a href="{{ route('admin.penghuni.qr') }}" class="btn btn-kost d-inline-flex align-items-center">
        <i class="bi bi-qr-code me-2" aria-hidden="true"></i>QR Pendaftaran
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
@endif

<form method="GET" action="{{ route('admin.penghuni') }}" class="row g-2 mb-3" role="search">
    <div class="col-md-5">
        <label for="cariPenghuni" class="visually-hidden">Cari nama atau nomor telepon</label>
        <input type="search" class="form-control" id="cariPenghuni" name="cari" value="{{ $cari }}" placeholder="Cari nama atau nomor telepon">
    </div>
    <div class="col-md-3">
        <label for="filterStatus" class="visually-hidden">Status pendaftaran</label>
        <select class="form-select" id="filterStatus" name="status">
            <option value="">Semua status</option>
            @foreach ($daftarStatus as $s)
                <option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto d-flex gap-2">
        <button type="submit" class="btn btn-kost"><i class="bi bi-search me-1" aria-hidden="true"></i>Cari</button>
        <a href="{{ route('admin.penghuni') }}" class="btn btn-outline-secondary d-inline-flex align-items-center">Reset</a>
    </div>
</form>

<div class="kartu p-3">
    @if ($daftar->isEmpty())
        <div class="text-center py-4">
            <i class="bi bi-people fs-1 text-secondary" aria-hidden="true"></i>
            <p class="mb-0 mt-2">{{ $cari || $status ? 'Tidak ada penghuni yang cocok.' : 'Belum ada data penghuni.' }}</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <caption class="visually-hidden">Daftar penghuni</caption>
                <thead><tr><th scope="col">Nama</th><th scope="col">Telepon</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                    @foreach ($daftar as $p)
                        <tr>
                            <td><div class="fw-semibold">{{ $p->nama }}</div><small class="text-secondary">{{ $p->email }}</small>
                                @if ($p->kamar_dipilih ?? null)
                                    <div><span class="badge text-bg-info">Memilih Kamar {{ $p->kamar_dipilih }}</span></div>
                                @endif
                            </td>
                            <td>
                                <a href="https://wa.me/{{ preg_replace(['/\D/', '/^0/'], ['', '62'], $p->no_telepon) }}" target="_blank" rel="noopener" aria-label="Kirim WhatsApp ke {{ $p->nama }}">
                                    <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>{{ $p->no_telepon }}
                                </a>
                            </td>
                            <td><span class="badge {{ ['Disetujui' => 'text-bg-success', 'Ditolak' => 'text-bg-danger'][$p->status_pendaftaran] ?? 'text-bg-warning' }}">{{ $p->status_pendaftaran }}</span></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($p->status_pendaftaran === 'Menunggu'
                                        ? [['Disetujui', 'Setujui', 'check-lg', 'btn-success'], ['Ditolak', 'Tolak', 'x-lg', 'btn-outline-danger']]
                                        : [['Menunggu', 'Batalkan status', 'arrow-counterclockwise', 'btn-outline-secondary']] as [$nilai, $label, $ikon, $gaya])
                                        <form method="POST" action="{{ route('admin.penghuni.status', $p->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status_pendaftaran" value="{{ $nilai }}">
                                            <button type="submit" class="btn btn-sm {{ $gaya }}"><i class="bi bi-{{ $ikon }} me-1" aria-hidden="true"></i>{{ $label }}</button>
                                        </form>
                                    @endforeach
                                    <a href="{{ route('admin.penghuni.ubah', $p->id) }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center" aria-label="Ubah {{ $p->nama }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalHapus"
                                            data-url="{{ route('admin.penghuni.hapus', $p->id) }}" data-nama="{{ $p->nama }}" aria-label="Hapus {{ $p->nama }}"><i class="bi bi-trash" aria-hidden="true"></i></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $daftar->links('pagination::bootstrap-5') }}</div>
    @endif
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h2 class="modal-title h5" id="judulHapus">Hapus penghuni?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body">Data <strong id="namaHapus"></strong> akan dihapus permanen.</div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <form method="POST" id="formHapus">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Ya, hapus</button>
            </form>
        </div>
    </div></div>
</div>

<script>
    document.getElementById('modalHapus').addEventListener('show.bs.modal', e => {
        document.getElementById('formHapus').action = e.relatedTarget.dataset.url;
        document.getElementById('namaHapus').textContent = e.relatedTarget.dataset.nama;
    });
</script>
@endsection
