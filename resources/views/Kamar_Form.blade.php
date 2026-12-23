@extends('Admin_Layout')

@section('title', $kamar ? 'Ubah Kamar' : 'Tambah Kamar')

@section('content')
<h1 class="h3 fw-bold mb-1">{{ $kamar ? 'Ubah Kamar' : 'Tambah Kamar' }}</h1>
<p class="text-secondary mb-3">Isian bertanda * wajib diisi.</p>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali isian berikut:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" enctype="multipart/form-data" class="kartu p-4" style="max-width: 820px;"
      action="{{ $kamar ? route('admin.kamar.perbarui', $kamar->id) : route('admin.kamar.simpan') }}"
      onsubmit="const b = this.querySelector('[type=submit]'); b.disabled = true; b.textContent = 'Menyimpan…';">
    @csrf
    @if ($kamar)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="nomor_kamar" class="form-label">Nomor kamar *</label>
            <input type="text" class="form-control" id="nomor_kamar" name="nomor_kamar" maxlength="20" required placeholder="Contoh: 1 atau A1" value="{{ old('nomor_kamar', $kamar->nomor_kamar ?? $nomorBerikutnya) }}">
        </div>
        <div class="col-md-6">
            <label for="tipe_kamar" class="form-label">Tipe kamar *</label>
            <input type="text" class="form-control" id="tipe_kamar" name="tipe_kamar" maxlength="50" required placeholder="Contoh: Standar" value="{{ old('tipe_kamar', $kamar->tipe_kamar ?? '') }}">
        </div>
        <div class="col-md-6">
            <label for="status" class="form-label">Status *</label>
            <select class="form-select" id="status" name="status">
                @foreach ($daftarStatus as $status)
                    <option value="{{ $status }}" @selected(old('status', $kamar->status ?? 'Tersedia') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="foto" class="form-label">Foto kamar (maks. 2 MB)</label>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">Kalau kosong, dipakai foto {{ $kamar && $kamar->foto ? 'yang sekarang' : 'default' }}.</div>
        </div>
        <fieldset class="col-12">
            <legend class="form-label fs-6">Fasilitas</legend>
            <div class="row row-cols-1 row-cols-sm-2 g-2">
                @foreach ($pilihan as $nama => $ikon)
                    <div class="col">
                        <label class="form-check border rounded-3 p-2 ps-5 d-block">
                            <input class="form-check-input" type="checkbox" name="fasilitas[]" value="{{ $nama }}" @checked(in_array($nama, old('fasilitas', $dipilih)))>
                            <i class="bi bi-{{ $ikon }} me-2" aria-hidden="true"></i>{{ $nama }}
                        </label>
                    </div>
                @endforeach
            </div>
        </fieldset>
        <fieldset class="col-12">
            <legend class="form-label fs-6">Harga sewa per bulan</legend>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="harga_dasar" class="form-label">Harga dasar kamar (Rp) *</label>
                    <input type="number" class="form-control" id="harga_dasar" name="harga_dasar" min="0" step="1" required
                           value="{{ old('harga_dasar', $rincian['dasar'] ?? (isset($kamar) ? (int) $kamar->harga_bulanan : '')) }}">
                </div>
                @foreach ($biayaListrik as $nama => $saran)
                    <div class="col-md-6" data-biaya="{{ $nama }}" hidden>
                        <label for="biaya-{{ $loop->index }}" class="form-label"><i class="bi bi-{{ $pilihan[$nama] }} me-1" aria-hidden="true"></i>Tambahan {{ $nama }} (Rp)</label>
                        <input type="number" class="form-control" id="biaya-{{ $loop->index }}" name="biaya[{{ $nama }}]" min="0" step="1"
                               value="{{ old('biaya.'.$nama, $rincian['biaya'][$nama] ?? ($kamar ? 0 : $saran)) }}">
                    </div>
                @endforeach
                <div class="col-12">
                    <label for="harga_bulanan" class="form-label fw-semibold">Total harga per bulan (Rp) *</label>
                    <input type="number" class="form-control form-control-lg" id="harga_bulanan" name="harga_bulanan" min="0" step="1" required
                           value="{{ old('harga_bulanan', isset($kamar) ? (int) $kamar->harga_bulanan : '') }}">
                    <div class="form-text">Terisi otomatis dari harga dasar dan tambahan. Anda boleh mengubahnya.</div>
                </div>
            </div>
        </fieldset>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="tampil_3d" name="tampil_3d" value="1"
                       @checked(old('_token') ? old('tampil_3d') : ($kamar->tampil_3d ?? true))
                       onchange="document.getElementById('pratinjau3d').hidden = !this.checked">
                <label class="form-check-label" for="tampil_3d"><i class="bi bi-box me-1" aria-hidden="true"></i>Tampilkan tur 3D</label>
            </div>
            <div class="form-text mb-2">Centang fasilitas di atas, perabotnya langsung muncul di bawah.</div>
            <div id="pratinjau3d" class="border rounded-4 overflow-hidden" @if (old('_token') ? ! old('tampil_3d') : ! ($kamar->tampil_3d ?? true)) hidden @endif>
                @include('Tampilan_kamar', ['kamar' => ['fasilitas' => array_map(fn ($n) => [null, $n], old('fasilitas', $dipilih))]])
            </div>
        </div>
        <div class="col-12">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" maxlength="1000">{{ old('deskripsi', $kamar->deskripsi ?? '') }}</textarea>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-kost">Simpan</button>
        <a href="{{ $kamar ? route('admin.kamar.detail', $kamar->id) : route('admin.kamar') }}" class="btn btn-outline-secondary d-inline-flex align-items-center">Batal</a>
    </div>
</form>

<script>
    (function () {
        const dasar = document.getElementById('harga_dasar');
        const total = document.getElementById('harga_bulanan');
        const kotak = document.querySelectorAll('[data-biaya]');
        const fasilitas = document.querySelectorAll('input[name="fasilitas[]"]');

        // Tampilkan isian tambahan hanya untuk fasilitas yang dicentang
        function tampilkan() {
            kotak.forEach(k => {
                const aktif = [...fasilitas].some(f => f.value === k.dataset.biaya && f.checked);
                k.hidden = !aktif;
                k.querySelector('input').disabled = !aktif;
            });
        }
        function hitung() {
            let jumlah = Number(dasar.value);
            kotak.forEach(k => { if (!k.hidden) jumlah += Number(k.querySelector('input').value); });
            total.value = dasar.value === '' ? '' : jumlah;
        }
        fasilitas.forEach(f => f.addEventListener('change', () => { tampilkan(); hitung(); }));
        [dasar, ...[...kotak].map(k => k.querySelector('input'))].forEach(i => i.addEventListener('input', hitung));
        tampilkan();
    })();
</script>
@endsection
