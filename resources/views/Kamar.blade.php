@extends('Admin_Layout')

@section('title', 'Kamar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 fw-bold mb-0">Kamar</h1>
    <a href="{{ route('admin.kamar.tambah') }}" class="btn btn-kost d-inline-flex align-items-center">
        <i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Tambah Kamar
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

<div class="row g-3">
    @foreach ($daftar as $kamar)
        <div class="col-md-6 col-xl-4">
            <article class="kartu overflow-hidden h-100 d-flex flex-column">
                <img src="{{ asset($kamar['foto']) }}" class="w-100" style="aspect-ratio: 16/10; object-fit: cover;" alt="Foto {{ $kamar['nama'] }}">
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h2 class="h5 fw-bold mb-0">{{ $kamar['nama'] }}</h2>
                        <span class="badge {{ ['Tersedia' => 'text-bg-success', 'Terisi' => 'text-bg-secondary'][$kamar['status']] ?? 'text-bg-warning' }}">{{ $kamar['status'] }}</span>
                    </div>
                    <p class="small text-secondary">{{ $kamar['tipe'] }}</p>
                    <ul class="list-unstyled row row-cols-2 g-2 small mb-3">
                        @foreach ($kamar['fasilitas'] as [$ikon, $nama])
                            <li class="col d-flex gap-2"><i class="bi bi-{{ $ikon }}" aria-hidden="true"></i><span>{{ $nama }}</span></li>
                        @endforeach
                    </ul>
                    <a href="{{ $kamar['id'] ? route('admin.kamar.detail', $kamar['id']) : route('admin.kamar.contoh') }}" class="btn btn-kost mt-auto d-flex align-items-center justify-content-center">
                        <i class="bi bi-eye me-2" aria-hidden="true"></i>Lihat detail <span class="visually-hidden">{{ $kamar['nama'] }}</span>
                    </a>
                </div>
            </article>
        </div>
    @endforeach
</div>
@endsection
