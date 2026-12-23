@extends('Admin_Layout')

@section('title', $penghuni ? 'Ubah Penghuni' : 'Tambah Penghuni')

@section('content')
<h1 class="h3 fw-bold mb-1">{{ $penghuni ? 'Ubah Penghuni' : 'Tambah Penghuni' }}</h1>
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

<form method="POST" class="kartu p-4" style="max-width: 820px;"
      action="{{ $penghuni ? route('admin.penghuni.perbarui', $penghuni->id) : route('admin.penghuni.simpan') }}">
    @csrf
    @if ($penghuni)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label for="nama" class="form-label">Nama lengkap *</label>
            <input type="text" class="form-control" id="nama" name="nama" maxlength="120" required value="{{ old('nama', $penghuni->nama ?? '') }}">
        </div>
        <div class="col-md-6">
            <label for="no_telepon" class="form-label">Nomor telepon / WhatsApp *</label>
            <input type="tel" class="form-control" id="no_telepon" name="no_telepon" maxlength="20" required placeholder="081234567890" value="{{ old('no_telepon', $penghuni->no_telepon ?? '') }}">
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" maxlength="150" value="{{ old('email', $penghuni->email ?? '') }}">
        </div>
        <div class="col-md-6">
            <label for="jenis_kelamin" class="form-label">Jenis kelamin</label>
            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin">
                <option value="">Pilih</option>
                @foreach (['Laki-laki', 'Perempuan'] as $jk)
                    <option value="{{ $jk }}" @selected(old('jenis_kelamin', $penghuni->jenis_kelamin ?? '') === $jk)>{{ $jk }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label for="alamat" class="form-label">Alamat asal</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" maxlength="1000">{{ old('alamat', $penghuni->alamat ?? '') }}</textarea>
        </div>
        <div class="col-md-6">
            <label for="status_pendaftaran" class="form-label">Status pendaftaran *</label>
            <select class="form-select" id="status_pendaftaran" name="status_pendaftaran">
                @foreach ($daftarStatus as $s)
                    <option value="{{ $s }}" @selected(old('status_pendaftaran', $penghuni->status_pendaftaran ?? 'Menunggu') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-kost">Simpan</button>
        <a href="{{ route('admin.penghuni') }}" class="btn btn-outline-secondary d-inline-flex align-items-center">Batal</a>
    </div>
</form>
@endsection
