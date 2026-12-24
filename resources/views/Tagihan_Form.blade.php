@extends('Admin_Layout')

@section('title', 'Buat Tagihan')

@section('content')
<h1 class="h3 fw-bold mb-4">Buat Tagihan</h1>

<div class="kartu p-4" style="max-width: 600px;">
    <form action="{{ route('admin.tagihan.simpan') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Penyewaan</label>
            <select name="penyewaan_id" class="form-select" required>
                <option value="">-- Pilih Penyewaan --</option>
                @foreach($penyewaan as $s)
                    <option value="{{ $s->id }}">{{ $s->nama_penghuni }} - Kamar {{ $s->nomor_kamar }} (Rp {{ number_format($s->harga_sewa, 0, ',', '.') }})</option>
                @endforeach
            </select>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Periode Mulai</label>
                <input type="date" name="periode_mulai" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Periode Selesai</label>
                <input type="date" name="periode_selesai" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Jatuh Tempo</label>
            <input type="date" name="tanggal_jatuh_tempo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah Tagihan (Rp)</label>
            <input type="number" name="jumlah_tagihan" class="form-control" min="0" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.tagihan') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
