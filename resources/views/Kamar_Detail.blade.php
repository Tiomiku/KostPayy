@extends('Admin_Layout')

@section('title', $kamar['nama'])

@section('content')
<a href="{{ route('admin.kamar') }}" class="btn btn-outline-secondary d-inline-flex align-items-center mb-3">
    <i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Kembali ke daftar kamar
</a>

@if (session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
@endif

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 fw-bold mb-0">{{ $kamar['nama'] }} <span class="badge text-bg-secondary fs-6 align-middle">{{ $kamar['status'] }}</span></h1>
    @if ($kamar['id'])
        <div class="d-flex gap-2">
            <a href="{{ route('admin.kamar.ubah', $kamar['id']) }}" class="btn btn-kost d-inline-flex align-items-center"><i class="bi bi-pencil me-2" aria-hidden="true"></i>Ubah</a>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus"><i class="bi bi-trash me-2" aria-hidden="true"></i>Hapus</button>
        </div>
    @endif
</div>

<div class="row g-3 mb-3">
    <div class="col-xl-7">
        <img src="{{ asset($kamar['foto']) }}" class="w-100 rounded-4" alt="Foto {{ $kamar['nama'] }}">
    </div>
    <div class="col-xl-5">
        <section class="kartu p-4 h-100">
            <h2 class="h5 fw-bold mb-3">Deskripsi</h2>
            <ul class="list-unstyled d-grid gap-3 mb-0">
                @foreach ($kamar['deskripsi'] as [$ikon, $teks])
                    <li class="d-flex align-items-center gap-3"><span class="ikon flex-shrink-0"><i class="bi bi-{{ $ikon }}" aria-hidden="true"></i></span>{{ $teks }}</li>
                @endforeach
            </ul>
            @if ($kamar['id'])
                <dl class="row mt-4 mb-0">
                    <dt class="col-6">Tipe</dt><dd class="col-6">{{ $kamar['tipe'] }}</dd>
                    @if ($kamar['rincian'])
                        <dt class="col-6">Harga dasar</dt><dd class="col-6">Rp {{ number_format($kamar['rincian']['dasar'], 0, ',', '.') }}</dd>
                        @foreach ($kamar['rincian']['biaya'] as $nama => $biaya)
                            <dt class="col-6">Tambahan {{ $nama }}</dt><dd class="col-6">Rp {{ number_format($biaya, 0, ',', '.') }}</dd>
                        @endforeach
                    @endif
                    <dt class="col-6">Sewa per bulan</dt><dd class="col-6">Rp {{ number_format($kamar['harga_bulanan'], 0, ',', '.') }}</dd>
                </dl>
            @endif
        </section>
    </div>
</div>

<section class="kartu p-4 mb-3">
    <h2 class="h5 fw-bold mb-3">Fasilitas</h2>
    <ul class="list-unstyled row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-0">
        @foreach ($kamar['fasilitas'] as [$ikon, $nama])
            <li class="col d-flex align-items-center gap-3"><span class="ikon flex-shrink-0"><i class="bi bi-{{ $ikon }}" aria-hidden="true"></i></span>{{ $nama }}</li>
        @endforeach
    </ul>
</section>

@if ($kamar['tampil3d'])
    @include('Tampilan_kamar')
@endif

@if ($kamar['id'])
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <div class="modal-header"><h2 class="modal-title h5" id="judulHapus">Hapus {{ $kamar['nama'] }}?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">Data dan foto kamar akan dihapus permanen.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('admin.kamar.hapus', $kamar['id']) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Ya, hapus</button>
                </form>
            </div>
        </div></div>
    </div>
@endif
@endsection
