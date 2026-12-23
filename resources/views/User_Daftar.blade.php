@extends('User_Layout')

@section('title', 'Daftar Penghuni')

@section('content')
<p class="text-center text-secondary">Kost milik <strong>{{ $pemilik->nama }}</strong></p>
<form method="POST" action="{{ route('user.daftar.proses', $kode) }}">
    @csrf
    @foreach ([['nama', 'Nama lengkap', 'text', 'name'], ['no_telepon', 'Nomor WhatsApp', 'tel', 'tel'], ['email', 'Email', 'email', 'email']] as [$n, $label, $tipe, $auto])
        <div class="mb-3">
            <label for="{{ $n }}" class="form-label">{{ $label }}</label>
            <input type="{{ $tipe }}" class="form-control" id="{{ $n }}" name="{{ $n }}" value="{{ old($n) }}" autocomplete="{{ $auto }}" required>
        </div>
    @endforeach
    <div class="mb-3">
        <label for="jenis_kelamin" class="form-label">Jenis kelamin</label>
        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="">Pilih</option>
            @foreach (['Laki-laki', 'Perempuan'] as $jk)
                <option value="{{ $jk }}" @selected(old('jenis_kelamin') === $jk)>{{ $jk }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="alamat" class="form-label">Alamat asal</label>
        <textarea class="form-control" id="alamat" name="alamat" rows="2" required>{{ old('alamat') }}</textarea>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password (min. 8 karakter)</label>
        <input type="password" class="form-control" id="password" name="password" minlength="8" autocomplete="new-password" required>
    </div>
    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Konfirmasi password</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
    </div>
    <button type="submit" class="btn btn-kost w-100">Daftar</button>
</form>
<p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('user.login') }}">Login</a></p>
@endsection
