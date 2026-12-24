@extends('Admin_Layout')

@section('title', 'Tambah Penyewaan')

@section('content')
<h1 class="h3 fw-bold mb-4">Tambah Penyewaan</h1>

<div class="kartu p-4" style="max-width: 600px;">
    <form action="{{ route('admin.penyewaan.simpan') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Penghuni</label>
            <select name="penghuni_id" class="form-select" required>
                <option value="">-- Pilih Penghuni --</option>
                @foreach($penghuni as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Kamar</label>
            <select name="kamar_id" class="form-select" required>
                <option value="">-- Pilih Kamar --</option>
                @foreach($kamar as $k)
                    <option value="{{ $k->id }}">Kamar {{ $k->nomor_kamar }}</option>
                @endforeach
            </select>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Sewa</label>
            <select name="jenis_sewa" class="form-select" required>
                <option value="Bulanan">Bulanan</option>
                <option value="Tahunan">Tahunan</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga Sewa (Rp)</label>
            <input type="number" name="harga_sewa" class="form-control" min="0" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.penyewaan') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
