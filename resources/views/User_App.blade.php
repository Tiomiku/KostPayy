<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - KostPay</title>
    <link rel="icon" href="{{ asset('image/logo-kostpay.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy:#0b2a52; --teal:#0a7a73; }
        html { scroll-behavior: smooth; }
        body { background: #f6f8fb; color: #16233b; }
        .navbar { background: #fff; border-bottom: 1px solid #e6ebf2; }
        .nav-link { font-weight: 500; }
        .nav-link:hover { color: var(--teal); }
        .btn { border-radius: 10px; }
        .btn-kost { background: var(--teal); color: #fff; }
        .btn-kost:hover { background: #086059; color: #fff; }
        .hero { border-radius: 20px; padding: 56px 32px; color: #fff;
                background: linear-gradient(90deg, rgba(11,42,82,.94) 35%, rgba(11,42,82,.35)), url("{{ asset('image/bg-kost.png') }}") center / cover; }
        .kategori { width: 104px; min-height: 88px; display: flex; flex-direction: column; align-items: center; justify-content: center;
                    gap: 6px; border: 1px solid #e3e9f2; border-radius: 16px; background: #fff; font-size: .8rem; flex-shrink: 0; }
        .kategori i { font-size: 1.6rem; color: var(--teal); }
        .kategori[aria-pressed="true"] { background: var(--teal); border-color: var(--teal); color: #fff; }
        .kategori[aria-pressed="true"] i { color: #fff; }
        .kartu { background: #fff; border: 1px solid #e3e9f2; border-radius: 18px; overflow: hidden; }
        .kartu-kamar { transition: transform .2s, box-shadow .2s; }
        .kartu-kamar:hover { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(11,42,82,.12); }
        footer { background: var(--navy); color: #cbd8ec; }
        :focus-visible { outline: 3px solid #f59e0b !important; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } .kartu-kamar { transition: none; } }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <a href="#utama" class="visually-hidden-focusable btn btn-warning m-2">Lewati ke konten utama</a>

    <nav class="navbar navbar-expand-md sticky-top" aria-label="Menu utama">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('user.beranda') }}">
                <img src="{{ asset('image/logo-kostpay.png') }}" alt="" height="36">KostPay
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('user.beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('user.beranda') }}#kategori">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('user.beranda') }}#daftar">Daftar Kamar</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <span><i class="bi bi-person-circle me-1" aria-hidden="true"></i>{{ auth()->user()->nama }}</span>
                    <form method="POST" action="{{ route('user.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main id="utama" class="container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="py-4 mt-4">
        <div class="container text-center small">KostPay · Sewa kamar kost jadi lebih mudah</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
