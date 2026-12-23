@php
    // Tentukan form yang tampil: setelah error, tetap di form yang tadi dikirim
    $aktif = session()->hasOldInput('nama') ? 'register'
           : (session()->hasOldInput('email') ? 'login' : ($mode ?? 'login'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - KostPay</title>
    <link rel="icon" href="{{ asset('images/logo-kostpay.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #eef6fd url("{{ asset('image/bg-kost.png') }}") left bottom / cover no-repeat fixed;
        }
        .auth-card { max-width: 400px; border: 0; border-radius: 20px; overflow: hidden; }
        .brand { color: #0b2a52; }
        .form-control { border-radius: 10px; padding: .6rem .9rem; }
        .form-control:focus { border-color: #0d8f87; box-shadow: 0 0 0 .2rem rgba(13,143,135,.2); }
        .btn-kost { background: #0d8f87; color: #fff; border-radius: 10px; padding: .7rem; }
        .btn-kost:hover, .btn-kost:focus { background: #0a6f69; color: #fff; }
        .btn-link { color: #0d8f87; }

        /* Animasi geser */
        .viewport { overflow: hidden; transition: height .5s ease; }
        .track { display: flex; align-items: flex-start; transition: transform .5s cubic-bezier(.65,0,.35,1); }
        .panel { flex: 0 0 100%; min-width: 0; opacity: 0; transition: opacity .4s ease; }
        .panel.active { opacity: 1; }
        .track.register { transform: translateX(-100%); }
        @media (prefers-reduced-motion: reduce) {
            .viewport, .track, .panel { transition: none; }
        }
    </style>
</head>
<body>
    <div class="position-absolute d-none d-lg-block" style="top: 7vh; left: 7vw; max-width: 520px;">
        <h1 class="brand fw-bold mb-2" style="font-size: 2.3rem;">
            Kelola Kost Jadi <span style="color: #0d8f87;">Lebih Mudah</span>
        </h1>
        <p class="text-secondary mb-3">Kamar, penghuni, dan pembayaran dalam satu tempat.</p>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge rounded-pill bg-white shadow-sm brand px-3 py-2">🏠 Data Kamar</span>
            <span class="badge rounded-pill bg-white shadow-sm brand px-3 py-2">👥 Data Penghuni</span>
            <span class="badge rounded-pill bg-white shadow-sm brand px-3 py-2">💳 Pembayaran</span>
        </div>
    </div>

    <main class="container-fluid min-vh-100 d-flex align-items-center justify-content-center justify-content-lg-end py-4 pe-lg-5">
        <div class="card auth-card shadow-lg w-100 me-lg-5">
            <div class="pt-4 text-center">
                <img src="{{ asset('image/logo-kostpay.png') }}" alt="" height="64" class="mb-2">
                <h3 class="brand fw-bold mb-0">KostPay</h3>
            </div>

            <div class="viewport" id="viewport">
                <div class="track {{ $aktif === 'register' ? 'register' : '' }}" id="track">

                    {{-- LOGIN --}}
                    <section class="panel px-4 px-md-5 pt-1 pb-4 {{ $aktif === 'login' ? 'active' : '' }}" data-panel="login">
                        <p class="text-secondary text-center mb-4">Masuk sebagai Admin</p>

                        @if (session('success'))
                            <div class="alert alert-success py-2">{{ session('success') }}</div>
                        @endif
                        @if ($aktif === 'login' && $errors->any())
                            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('admin.login.proses') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="login_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="login_email" name="email"
                                       value="{{ $aktif === 'login' ? old('email') : '' }}" required>
                            </div>
                            <div class="mb-4">
                                <label for="login_password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="login_password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-kost w-100">Masuk</button>
                        </form>
                        <p class="text-center small mt-3 mb-0">
                            Belum punya akun?
                            <button type="button" class="btn btn-link btn-sm p-0 align-baseline" data-target="register">Daftar Admin</button>
                        </p>
                    </section>

                    {{-- REGISTER --}}
                    <section class="panel px-4 px-md-5 pt-1 pb-4 {{ $aktif === 'register' ? 'active' : '' }}" data-panel="register">
                        <p class="text-secondary text-center mb-4">Buat akun Admin</p>

                        @if ($aktif === 'register' && $errors->any())
                            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('admin.register.proses') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" required>
                            </div>
                            <div class="mb-3">
                                <label for="reg_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="reg_email" name="email"
                                       value="{{ $aktif === 'register' ? old('email') : '' }}" maxlength="150" required>
                            </div>
                            <div class="mb-3">
                                <label for="reg_password" class="form-label">Password (min. 8 karakter)</label>
                                <input type="password" class="form-control" id="reg_password" name="password" minlength="8" required>
                            </div>
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                            </div>
                            <button type="submit" class="btn btn-kost w-100">Daftar</button>
                        </form>
                        <p class="text-center small mt-3 mb-0">
                            Sudah punya akun?
                            <button type="button" class="btn btn-link btn-sm p-0 align-baseline" data-target="login">Login</button>
                        </p>
                    </section>

                </div>
            </div>
        </div>
    </main>

    <script>
        const viewport = document.getElementById('viewport');
        const track = document.getElementById('track');
        const panels = document.querySelectorAll('.panel');
        const urls = { login: @json(route('login')), register: @json(route('admin.register')) };

        function tampilkan(nama) {
            track.classList.toggle('register', nama === 'register');
            panels.forEach(p => {
                const aktif = p.dataset.panel === nama;
                p.classList.toggle('active', aktif);
                p.inert = !aktif; // form tersembunyi tidak bisa difokus
                if (aktif) viewport.style.height = p.offsetHeight + 'px';
            });
        }

        document.querySelectorAll('[data-target]').forEach(tombol => {
            tombol.addEventListener('click', () => {
                tampilkan(tombol.dataset.target);
                history.replaceState(null, '', urls[tombol.dataset.target]);
            });
        });

        // Sesuaikan tinggi card jika ukuran form berubah
        const pengamat = new ResizeObserver(() => {
            viewport.style.height = document.querySelector('.panel.active').offsetHeight + 'px';
        });
        panels.forEach(p => pengamat.observe(p));

        tampilkan(@json($aktif));
    </script>
</body>
</html>
