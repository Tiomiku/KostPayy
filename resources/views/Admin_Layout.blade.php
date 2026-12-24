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
        :root { --navy:#0b2a52; --teal:#0a7a73; --teal-soft:#e3f5f3; --bg:#f4f7fb; --line:#e3e9f2; --muted:#526079; }
        html { font-size: 100%; }
        body { background: var(--bg); color: #16233b; }
        .sidebar { --bs-offcanvas-width: 260px; background: var(--navy) !important; color: #fff; }
        .sidebar .menu-item small { color: #fff; }
        @media (min-width: 992px) {
            .sidebar { position: fixed; inset: 0 auto 0 0; width: 260px; overflow-y: auto; }
            .konten { margin-left: 260px; }
        }
        .menu-item { display: flex; align-items: center; gap: .75rem; width: 100%; min-height: 44px; padding: .55rem .9rem;
                     border: 0; border-radius: 10px; background: none; color: #dbe6f5; text-decoration: none; text-align: left; }
        a.menu-item:hover, button.menu-item:hover { background: rgba(255,255,255,.1); color: #fff; }
        .menu-item.aktif { background: var(--teal); color: #fff; font-weight: 600; }
        .menu-item[aria-disabled="true"] { color: #9fb0ca; cursor: default; }
        .kartu { background: #fff; border: 1px solid var(--line); border-radius: 16px; }
        .ikon { width: 44px; height: 44px; display: grid; place-items: center; border-radius: 12px; background: var(--teal-soft); color: var(--teal); font-size: 1.25rem; }
        .angka { font-size: 1.9rem; font-weight: 700; color: var(--navy); }
        .text-secondary { color: var(--muted) !important; }
        .btn { min-height: 44px; border-radius: 10px; }
        .btn-kost { background: var(--teal); border-color: var(--teal); color: #fff; }
        .btn-kost:hover { background: #086059; color: #fff; }
        :focus-visible { outline: 3px solid #f59e0b !important; outline-offset: 2px; }
        .skip { position: absolute; left: 1rem; top: -100px; z-index: 2000; }
        .skip:focus { top: 1rem; }

        /* ===== Pengaturan aksesibilitas ===== */
        html.teks-besar { font-size: 115%; }
        html.teks-sangat-besar { font-size: 130%; }
        html.spasi body { letter-spacing: .05em; word-spacing: .15em; line-height: 1.9; }
        html.garis-tautan a, html.garis-tautan .btn-link { text-decoration: underline !important; }
        html.tanpa-animasi * { transition: none !important; animation: none !important; }
        html.kontras { --bg:#000; --line:#fff; --muted:#fff; --teal-soft:#000; }
        html.kontras body, html.kontras .kartu, html.kontras .topbar, html.kontras .sidebar,
        html.kontras .modal-content, html.kontras .offcanvas, html.kontras .form-control, html.kontras .form-select, html.kontras .input-group-text,
        html.kontras .dropdown-menu, html.kontras .list-group-item { background: #000 !important; color: #fff !important; border-color: #fff !important; }
        html.kontras .angka, html.kontras .ikon, html.kontras a, html.kontras h1, html.kontras h2, html.kontras .menu-item,
        html.kontras .dropdown-item, html.kontras .btn-link { color: #ffe600 !important; }
        html.kontras .btn, html.kontras .menu-item.aktif { background: #ffe600 !important; border-color: #ffe600 !important; color: #000 !important; }
        html.kontras .btn-link { background: transparent !important; color: #ffe600 !important; }
        html.kontras .breadcrumb-item, html.kontras .breadcrumb-item::before, html.kontras .form-control::placeholder { color: #fff !important; }
        html.kontras .btn-close { filter: invert(1); }
    </style>
    <script>
        // Terapkan preferensi sebelum halaman tampil
        let prefs = {};
        try { prefs = JSON.parse(localStorage.getItem('kostpay-a11y')) || {}; } catch (e) {}
        function terapkanPrefs() {
            const c = document.documentElement.classList;
            c.toggle('teks-besar', prefs.teks === '115');
            c.toggle('teks-sangat-besar', prefs.teks === '130');
            ['kontras', 'spasi', 'garis-tautan', 'tanpa-animasi'].forEach(k => c.toggle(k, !!prefs[k]));
        }
        terapkanPrefs();
    </script>
</head>
<body>
    <a href="#utama" class="btn btn-warning skip">Lewati ke konten utama</a>

    {{-- SIDEBAR --}}
    <nav class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Menu utama">
        <div class="d-flex flex-column w-100 p-3">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <span class="fs-4 fw-bold d-flex align-items-center gap-2">
                    <span class="bg-white rounded-3 p-1 d-inline-flex"><img src="{{ asset('image/logo-kostpay.png') }}" alt="" width="36" height="36" style="object-fit: contain;"></span>KostPay
                </span>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup menu"></button>
            </div>
            <ul class="list-unstyled d-grid gap-1 mb-4" id="daftarMenu">
                <li><a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif><i class="bi bi-grid" aria-hidden="true"></i>Dashboard</a></li>
                <li><a href="{{ route('admin.kamar') }}" class="menu-item {{ request()->routeIs('admin.kamar*') ? 'aktif' : '' }}" @if(request()->routeIs('admin.kamar*')) aria-current="page" @endif><i class="bi bi-door-closed" aria-hidden="true"></i>Kamar</a></li>
                <li><a href="{{ route('admin.penghuni') }}" class="menu-item {{ request()->routeIs('admin.penghuni*') ? 'aktif' : '' }}" @if(request()->routeIs('admin.penghuni*')) aria-current="page" @endif><i class="bi bi-people" aria-hidden="true"></i>Penghuni</a></li>
                <li><a href="{{ route('admin.penyewaan') }}" class="menu-item {{ request()->routeIs('admin.penyewaan*') ? 'aktif' : '' }}" @if(request()->routeIs('admin.penyewaan*')) aria-current="page" @endif><i class="bi bi-key" aria-hidden="true"></i>Penyewaan</a></li>
                <li><a href="{{ route('admin.tagihan') }}" class="menu-item {{ request()->routeIs('admin.tagihan*') ? 'aktif' : '' }}" @if(request()->routeIs('admin.tagihan*')) aria-current="page" @endif><i class="bi bi-receipt" aria-hidden="true"></i>Tagihan</a></li>
                <li><a href="{{ route('admin.laporan') }}" class="menu-item {{ request()->routeIs('admin.laporan*') ? 'aktif' : '' }}" @if(request()->routeIs('admin.laporan*')) aria-current="page" @endif><i class="bi bi-bar-chart" aria-hidden="true"></i>Laporan</a></li>
            </ul>
            <div class="mt-auto d-grid gap-1">
                <button type="button" class="menu-item" data-bs-toggle="modal" data-bs-target="#modalBantuan"><i class="bi bi-question-circle" aria-hidden="true"></i>Bantuan</button>
                <button type="button" class="menu-item" data-bs-toggle="modal" data-bs-target="#modalKeluar"><i class="bi bi-box-arrow-right" aria-hidden="true"></i>Keluar</button>
            </div>
        </div>
    </nav>

    <div class="konten">
        <header class="topbar bg-white border-bottom px-3 px-lg-4 py-2 d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <form class="flex-grow-1" style="max-width: 360px;" role="search" id="formCari">
                <label for="cari" class="visually-hidden">Cari menu atau bantuan</label>
                <input type="search" class="form-control" id="cari" list="pilihanCari" placeholder="Cari menu… (tekan /)" autocomplete="off">
                <datalist id="pilihanCari">
                    <option value="Dashboard"><option value="Kamar"><option value="Penghuni"><option value="Penyewaan"><option value="Tagihan"><option value="Laporan"><option value="Aksesibilitas"><option value="Bantuan"><option value="Keluar">
                </datalist>
            </form>
            <button type="button" class="btn btn-kost ms-auto" data-bs-toggle="offcanvas" data-bs-target="#panelAkses" aria-controls="panelAkses">
                <i class="bi bi-universal-access-circle me-1" aria-hidden="true"></i>Aksesibilitas
            </button>
            <div class="text-end d-none d-md-block ms-2">
                <div class="fw-semibold lh-sm">{{ Auth::user()->nama ?? $admin->nama ?? 'Admin' }}</div>
                <small class="text-secondary">Admin</small>
            </div>
        </header>

        <main id="utama" class="p-3 p-lg-4" tabindex="-1">
            @yield('content')
        </main>
    </div>

    {{-- PANEL AKSESIBILITAS --}}
    <div class="offcanvas offcanvas-end" tabindex="-1" id="panelAkses" aria-labelledby="judulAkses">
        <div class="offcanvas-header">
            <h2 class="offcanvas-title h5" id="judulAkses">Pengaturan aksesibilitas</h2>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
            <fieldset class="mb-4">
                <legend class="h6">Ukuran teks</legend>
                @foreach (['100' => 'Normal', '115' => 'Besar', '130' => 'Sangat besar'] as $nilai => $label)
                    <div class="form-check"><input class="form-check-input" type="radio" name="teks" id="teks{{ $nilai }}" value="{{ $nilai }}"><label class="form-check-label" for="teks{{ $nilai }}">{{ $label }}</label></div>
                @endforeach
            </fieldset>
            @foreach (['kontras' => 'Kontras tinggi (low vision)', 'spasi' => 'Spasi teks lebar (disleksia)', 'garis-tautan' => 'Garis bawahi tautan', 'tanpa-animasi' => 'Matikan animasi', 'tanpa-pintasan' => 'Matikan pintasan satu tombol'] as $kunci => $label)
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" id="opsi-{{ $kunci }}" data-opsi="{{ $kunci }}"><label class="form-check-label" for="opsi-{{ $kunci }}">{{ $label }}</label></div>
            @endforeach
            <div class="d-grid gap-2 mt-4">
                <button type="button" class="btn btn-kost" id="bacakan"><i class="bi bi-volume-up me-1" aria-hidden="true"></i>Bacakan halaman</button>
                <button type="button" class="btn btn-outline-secondary" id="reset">Kembalikan ke awal</button>
            </div>
        </div>
    </div>

    {{-- BANTUAN --}}
    <div class="modal fade" id="modalBantuan" tabindex="-1" aria-labelledby="judulBantuan" aria-hidden="true">
        <div class="modal-dialog"><div class="modal-content">
            <div class="modal-header"><h2 class="modal-title h5" id="judulBantuan">Bantuan</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <p><kbd>/</kbd> cari menu<br><kbd>?</kbd> buka bantuan<br><kbd>Alt</kbd> + <kbd>A</kbd> pengaturan aksesibilitas<br><kbd>Esc</kbd> tutup jendela<br><kbd>Tab</kbd> pindah antar tombol</p>
                <p class="mb-0">Semua menu admin kini sudah aktif dan siap digunakan.</p>
            </div>
        </div></div>
    </div>

    {{-- KONFIRMASI KELUAR --}}
    <div class="modal fade" id="modalKeluar" tabindex="-1" aria-labelledby="judulKeluar" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <div class="modal-header"><h2 class="modal-title h5" id="judulKeluar">Keluar dari KostPay?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">Anda perlu login lagi untuk membuka dashboard.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('admin.logout') }}" id="formKeluar">
                    @csrf
                    <button type="submit" class="btn btn-danger">Ya, keluar</button>
                </form>
            </div>
        </div></div>
    </div>

    {{-- Pesan status --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast" id="pesan" role="status" aria-live="polite"><div class="toast-body" id="isiPesan"></div></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const $ = id => document.getElementById(id);
        const beritahu = teks => { $('isiPesan').textContent = teks; bootstrap.Toast.getOrCreateInstance($('pesan')).show(); };
        const panel = () => bootstrap.Offcanvas.getOrCreateInstance($('panelAkses'));
        const bantuan = () => bootstrap.Modal.getOrCreateInstance($('modalBantuan'));

        // Pengaturan aksesibilitas
        function sinkron() {
            document.querySelectorAll('[name=teks]').forEach(r => r.checked = r.value === (prefs.teks || '100'));
            document.querySelectorAll('[data-opsi]').forEach(c => c.checked = !!prefs[c.dataset.opsi]);
        }
        function simpan(pesan) {
            terapkanPrefs();
            try { localStorage.setItem('kostpay-a11y', JSON.stringify(prefs)); } catch (e) {}
            sinkron();
            beritahu(pesan);
        }
        sinkron();
        document.querySelectorAll('[name=teks]').forEach(r => r.addEventListener('change', () => { prefs.teks = r.value; simpan('Ukuran teks diubah'); }));
        document.querySelectorAll('[data-opsi]').forEach(c => c.addEventListener('change', () => { prefs[c.dataset.opsi] = c.checked; simpan('Pengaturan disimpan'); }));
        $('reset').addEventListener('click', () => { prefs = {}; speechSynthesis?.cancel(); simpan('Dikembalikan ke pengaturan awal'); });

        // Bacakan halaman
        $('bacakan').addEventListener('click', () => {
            if (!('speechSynthesis' in window)) return beritahu('Browser ini belum mendukung pembacaan suara.');
            if (speechSynthesis.speaking) { speechSynthesis.cancel(); return beritahu('Pembacaan dihentikan'); }
            const suara = new SpeechSynthesisUtterance($('utama').innerText);
            suara.lang = 'id-ID';
            speechSynthesis.speak(suara);
            beritahu('Membacakan halaman. Klik lagi untuk berhenti.');
        });
        window.addEventListener('pagehide', () => window.speechSynthesis?.cancel());

        // Pencarian menu
        $('formCari').addEventListener('submit', e => {
            e.preventDefault();
            const q = $('cari').value.trim().toLowerCase();
            const aksi = {
                dashboard: () => location.href = @json(route('admin.dashboard')),
                kamar: () => location.href = @json(route('admin.kamar')),
                penghuni: () => location.href = @json(route('admin.penghuni')),
                penyewaan: () => location.href = @json(route('admin.penyewaan')),
                tagihan: () => location.href = @json(route('admin.tagihan')),
                laporan: () => location.href = @json(route('admin.laporan')),
                aksesibilitas: () => panel().show(),
                bantuan: () => bantuan().show(),
                keluar: () => bootstrap.Modal.getOrCreateInstance($('modalKeluar')).show(),
            };
            const cocok = q && Object.keys(aksi).find(k => k.startsWith(q));
            cocok ? aksi[cocok]() : beritahu('Menu tidak ditemukan. Coba: Dashboard, Kamar, Penghuni, Penyewaan, Tagihan, Laporan, Aksesibilitas, Bantuan, atau Keluar.');
        });

        // Pintasan keyboard
        document.addEventListener('keydown', e => {
            if (e.altKey && e.code === 'KeyA') { e.preventDefault(); return panel().toggle(); }
            if (prefs['tanpa-pintasan'] || e.target.matches('input, textarea, select') || e.ctrlKey || e.metaKey) return;
            if (e.key === '/') { e.preventDefault(); $('cari').focus(); }
            if (e.key === '?') bantuan().show();
        });

        // Status saat keluar, sekaligus mencegah klik ganda
        $('formKeluar').addEventListener('submit', e => {
            const b = e.target.querySelector('button');
            b.disabled = true;
            b.textContent = 'Sedang keluar…';
        });
    </script>
</body>
</html>
