@extends('User_App')

@section('title', $kamar['nama'])

@section('content')
<nav aria-label="Lokasi halaman">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('user.beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $kamar['nama'] }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <img src="{{ asset($kamar['foto']) }}" class="w-100 rounded-4 mb-3" style="max-height: 440px; object-fit: cover;" alt="Foto {{ $kamar['nama'] }}">

        <section class="kartu p-4 mb-3">
            <h2 class="h5 fw-bold">Deskripsi</h2>
            <p class="mb-0">{{ $kamar['deskripsi'][0][1] }}</p>
        </section>

        <section class="kartu p-4 mb-3">
            <h2 class="h5 fw-bold mb-3">Fasilitas</h2>
            <ul class="list-unstyled row row-cols-1 row-cols-sm-2 g-3 mb-0">
                @foreach ($kamar['fasilitas'] as [$ikon, $nama])
                    <li class="col d-flex align-items-center gap-3"><i class="bi bi-{{ $ikon }} fs-4" style="color: var(--teal);" aria-hidden="true"></i>{{ $nama }}</li>
                @endforeach
            </ul>
        </section>

        @if ($kamar['tampil3d'])
            @include('Tampilan_kamar')
        @endif
    </div>

    <div class="col-lg-4">
        <aside class="kartu p-4 sticky-lg-top" style="top: 90px;" aria-label="Ringkasan sewa">
            <h1 class="h4 fw-bold mb-0">{{ $kamar['nama'] }}</h1>
            <p class="text-secondary">{{ $kamar['tipe'] }}</p>
            <p class="fs-3 fw-bold mb-3">Rp {{ number_format($kamar['harga_bulanan'], 0, ',', '.') }}<span class="fs-6 fw-normal text-secondary"> / bulan</span></p>

            @if ($dipilih)
                <div class="alert alert-success">Anda memilih kamar ini. Pemilik kost akan mengatur penyewaannya.</div>
                <form method="POST" action="{{ route('user.batal') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">Batalkan pilihan</button>
                </form>
            @else
                <form method="POST" action="{{ route('user.pilih', $kamar['id']) }}" onsubmit="return confirm('Pilih kamar ini?')">
                    @csrf
                    <button type="submit" class="btn btn-kost btn-lg w-100"><i class="bi bi-check-circle me-2" aria-hidden="true"></i>Pilih kamar ini</button>
                </form>
            @endif
        </aside>
    </div>
</div>
@endsection
