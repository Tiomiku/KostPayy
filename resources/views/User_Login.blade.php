@extends('User_Layout')

@section('title', 'Login Penghuni')

@section('content')
<form method="POST" action="{{ route('user.login.proses') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
    </div>
    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
    </div>
    <button type="submit" class="btn btn-kost w-100">Masuk</button>
</form>
<p class="text-center text-secondary mt-3 mb-0">Belum punya akun? Pindai QR Code dari pemilik kost.</p>
@endsection
