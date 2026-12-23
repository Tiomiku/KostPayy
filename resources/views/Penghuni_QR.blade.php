@extends('Admin_Layout')

@section('title', 'QR Pendaftaran')

@section('content')
<h1 class="h3 fw-bold mb-1">QR Pendaftaran Penghuni</h1>
<p class="text-secondary mb-3">Calon penghuni memindai kode ini, lalu mendaftar sendiri.</p>

@if (session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif

<div class="kartu p-4 text-center" style="max-width: 460px;">
    <div id="qr" class="d-inline-block bg-white p-3 rounded-3 mx-auto" role="img" aria-label="QR Code pendaftaran"></div>
    <label for="link" class="visually-hidden">Link pendaftaran</label>
    <input type="text" class="form-control my-3" id="link" value="{{ $link }}" readonly>
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <button type="button" class="btn btn-kost" id="salin"><i class="bi bi-clipboard me-1" aria-hidden="true"></i>Salin link</button>
        <a class="btn btn-success d-inline-flex align-items-center" target="_blank" rel="noopener"
           href="https://wa.me/?text={{ urlencode('Silakan daftar sebagai penghuni kost: '.$link) }}"><i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Kirim WhatsApp</a>
        <form method="POST" action="{{ route('admin.penghuni.qr.ulang') }}" onsubmit="return confirm('QR lama tidak akan berlaku lagi. Lanjutkan?')">
            @csrf
            <button type="submit" class="btn btn-outline-danger">Buat QR baru</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById('qr'), { text: @json($link), width: 240, height: 240 });
    document.getElementById('salin').addEventListener('click', function () {
        const input = document.getElementById('link');
        input.select();
        navigator.clipboard ? navigator.clipboard.writeText(input.value) : document.execCommand('copy');
        this.textContent = 'Link disalin';
    });
</script>
@endsection
