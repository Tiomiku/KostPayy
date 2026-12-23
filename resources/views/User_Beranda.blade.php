@extends('User_App')

@section('title', 'Beranda')

@section('content')
@php $status = $penghuni->status_pendaftaran ?? 'Tidak ditemukan'; @endphp

<section class="hero mb-4">
    <h1 class="fw-bold">Halo, {{ $user->nama }}</h1>
    <p class="fs-5 mb-4">Temukan kamar yang paling nyaman untukmu.</p>
    @if ($status === 'Disetujui')
        <form role="search" class="row g-2" style="max-width: 460px;" onsubmit="event.preventDefault(); document.getElementById('daftar').scrollIntoView();">
            <div class="col">
                <label for="cari" class="visually-hidden">Cari kamar</label>
                <input type="search" id="cari" class="form-control form-control-lg" placeholder="Cari nomor atau tipe kamar">
            </div>
            <div class="col-auto"><button type="submit" class="btn btn-kost btn-lg"><i class="bi bi-search" aria-hidden="true"></i><span class="visually-hidden">Cari</span></button></div>
        </form>
    @endif
</section>

@if ($status !== 'Disetujui')
    <div class="alert {{ $status === 'Ditolak' ? 'alert-danger' : 'alert-warning' }}" role="status">
        Status pendaftaran: <strong>{{ $status }}</strong>.
        {{ $status === 'Menunggu' ? 'Data Anda sedang diperiksa pemilik kost.' : 'Silakan hubungi pemilik kost.' }}
    </div>
@else
    <section id="kategori" class="mb-4" aria-labelledby="judulKategori">
        <h2 id="judulKategori" class="h5 fw-bold">Kategori fasilitas</h2>
        <div class="d-flex gap-2 overflow-auto py-2">
            <button type="button" class="kategori" data-nilai="" aria-pressed="true"><i class="bi bi-grid" aria-hidden="true"></i>Semua</button>
            @foreach (['AC' => 'snow', 'WiFi' => 'wifi', 'Kamar mandi dalam' => 'droplet', 'Kipas angin' => 'fan', 'Tempat tidur' => 'moon-stars', 'Meja belajar' => 'pencil-square', 'Lemari' => 'archive'] as $nama => $ikon)
                <button type="button" class="kategori" data-nilai="{{ $nama }}" aria-pressed="false"><i class="bi bi-{{ $ikon }}" aria-hidden="true"></i>{{ $nama }}</button>
            @endforeach
        </div>
    </section>

    <section id="daftar" aria-labelledby="judulDaftar">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <h2 id="judulDaftar" class="h5 fw-bold mb-0">Kamar tersedia</h2>
            <span class="small text-secondary" id="jumlah" aria-live="polite"></span>
        </div>

        <div class="row g-4">
            @foreach ($daftar as $kamar)
                <div class="col-sm-6 col-lg-4 kamar" data-fasilitas="{{ json_encode(array_column($kamar['fasilitas'], 1)) }}" data-teks="{{ $kamar['nama'] }} {{ $kamar['tipe'] }}">
                    <article class="kartu kartu-kamar h-100 d-flex flex-column">
                        <div class="position-relative">
                            <img src="{{ asset($kamar['foto']) }}" class="w-100" style="aspect-ratio: 16/10; object-fit: cover;" alt="Foto {{ $kamar['nama'] }}">
                            <span class="badge position-absolute top-0 start-0 m-2 {{ $penghuni->kamar_id === $kamar['id'] ? 'text-bg-warning' : 'text-bg-success' }}">
                                {{ $penghuni->kamar_id === $kamar['id'] ? 'Pilihan Anda' : 'Tersedia' }}
                            </span>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <h3 class="h5 fw-bold mb-0">{{ $kamar['nama'] }}</h3>
                            <p class="text-secondary small mb-2">{{ $kamar['tipe'] }}</p>
                            <ul class="list-unstyled d-flex flex-wrap gap-3 fs-5" style="color: var(--teal);">
                                @foreach ($kamar['fasilitas'] as [$ikon, $nama])
                                    <li title="{{ $nama }}"><i class="bi bi-{{ $ikon }}" aria-hidden="true"></i><span class="visually-hidden">{{ $nama }}</span></li>
                                @endforeach
                            </ul>
                            <a href="{{ route('user.kamar', $kamar['id']) }}" class="btn btn-kost mt-auto">Lihat detail <span class="visually-hidden">{{ $kamar['nama'] }}</span></a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div id="kosong" class="kartu text-center p-5" hidden>
            <i class="bi bi-door-closed fs-1 text-secondary" aria-hidden="true"></i>
            <p class="mb-0 mt-2">Belum ada kamar yang cocok.</p>
        </div>
    </section>

    <script>
        (function () {
            const tombol = document.querySelectorAll('.kategori');
            const kamar = document.querySelectorAll('.kamar');
            const cari = document.getElementById('cari');
            const dipilih = new Set();

            function terapkan() {
                const kata = cari.value.trim().toLowerCase();
                let tampil = 0;
                kamar.forEach(k => {
                    const punya = JSON.parse(k.dataset.fasilitas);
                    k.hidden = ![...dipilih].every(f => punya.includes(f)) || !k.dataset.teks.toLowerCase().includes(kata);
                    if (!k.hidden) tampil++;
                });
                tombol.forEach(t => t.setAttribute('aria-pressed', t.dataset.nilai ? dipilih.has(t.dataset.nilai) : dipilih.size === 0));
                document.getElementById('jumlah').textContent = tampil + ' kamar';
                document.getElementById('kosong').hidden = tampil > 0;
            }
            tombol.forEach(t => t.addEventListener('click', () => {
                const n = t.dataset.nilai;
                if (!n) dipilih.clear();
                else dipilih.has(n) ? dipilih.delete(n) : dipilih.add(n);
                terapkan();
            }));
            cari.addEventListener('input', terapkan);
            terapkan();
        })();
    </script>
@endif
@endsection
