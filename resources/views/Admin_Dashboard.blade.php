@extends('Admin_Layout')

@section('title', 'Dashboard')

@section('content')
            <nav aria-label="Lokasi halaman"><ol class="breadcrumb small mb-2"><li class="breadcrumb-item">Admin</li><li class="breadcrumb-item active" aria-current="page">Dashboard</li></ol></nav>
            <h1 class="h3 fw-bold mb-1">{{ $sapaan }}, {{ $admin->nama }}</h1>
            <p class="text-secondary mb-4">{{ $tanggal }} · Ringkasan kost Anda.</p>

            <section aria-label="Ringkasan" class="row g-3 mb-4">
                @foreach ([
                    ['door-closed', 'Total kamar', $totalKamar, $totalKamar ? 'Kamar terdaftar' : 'Belum ada kamar'],
                    ['people', 'Total penghuni', $totalPenghuni, $totalPenghuni ? 'Penghuni terdaftar' : 'Belum ada penghuni'],
                    ['wallet2', 'Pemasukan bulan ini', '—', 'Tersedia setelah fitur tagihan aktif'],
                    ['exclamation-circle', 'Belum bayar', '—', 'Tersedia setelah fitur tagihan aktif'],
                ] as [$ikon, $judul, $nilai, $ket])
                    <div class="col-sm-6 col-xl-3">
                        <article class="kartu p-3 h-100">
                            <div class="ikon mb-3"><i class="bi bi-{{ $ikon }}" aria-hidden="true"></i></div>
                            <h2 class="h6 text-secondary mb-1">{{ $judul }}</h2>
                            <div class="angka">{{ $nilai }}</div>
                            <small class="text-secondary">{{ $ket }}</small>
                        </article>
                    </div>
                @endforeach
            </section>

            <div class="row g-3">
                <section class="col-xl-7">
                    <div class="kartu p-4 h-100">
                        <h2 class="h5 fw-bold">Langkah memulai</h2>
                        <p class="text-secondary">Ikuti urutan ini agar tagihan bisa dibuat.</p>
                        <ol class="list-group list-group-flush">
                            @foreach ([
                                ['Buat akun admin', true],
                                ['Tambahkan kamar', $totalKamar > 0],
                                ['Daftarkan penghuni', $totalPenghuni > 0],
                                ['Atur penyewaan dan tagihan', false],
                            ] as $i => [$langkah, $selesai])
                                <li class="list-group-item d-flex align-items-center gap-3 px-0">
                                    <i class="bi {{ $selesai ? 'bi-check-circle-fill text-success' : 'bi-circle text-secondary' }} fs-5" aria-hidden="true"></i>
                                    <span>{{ $i + 1 }}. {{ $langkah }}</span>
                                    <span class="ms-auto small text-secondary">{{ $selesai ? 'Selesai' : 'Belum' }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </section>
                <section class="col-xl-5">
                    <div class="kartu p-4 h-100 text-center d-flex flex-column justify-content-center">
                        <i class="bi bi-bar-chart fs-1 text-secondary" aria-hidden="true"></i>
                        <h2 class="h5 fw-bold mt-2">Grafik pemasukan</h2>
                        <p class="text-secondary mb-0">Belum ada pembayaran untuk ditampilkan.</p>
                    </div>
                </section>
            </div>
@endsection
