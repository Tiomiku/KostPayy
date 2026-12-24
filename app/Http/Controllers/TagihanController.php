<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TagihanController extends Controller
{
    public function index()
    {
        $adminId = Auth::id();
        $data = DB::table('pembayaran')
            ->join('penyewaan', 'pembayaran.penyewaan_id', '=', 'penyewaan.id')
            ->join('penghuni', 'penyewaan.penghuni_id', '=', 'penghuni.id')
            ->join('kamar', 'penyewaan.kamar_id', '=', 'kamar.id')
            ->where('kamar.admin_id', $adminId)
            ->select('pembayaran.*', 'penghuni.nama as nama_penghuni', 'kamar.nomor_kamar')
            ->orderByDesc('pembayaran.id')
            ->get();

        return view('Tagihan', compact('data'));
    }

    public function create()
    {
        $adminId = Auth::id();
        $penyewaan = DB::table('penyewaan')
            ->join('penghuni', 'penyewaan.penghuni_id', '=', 'penghuni.id')
            ->join('kamar', 'penyewaan.kamar_id', '=', 'kamar.id')
            ->where('kamar.admin_id', $adminId)
            ->select('penyewaan.*', 'penghuni.nama as nama_penghuni', 'kamar.nomor_kamar')
            ->get();

        return view('Tagihan_Form', compact('penyewaan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyewaan_id' => 'required|exists:penyewaan,id',
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
            'tanggal_jatuh_tempo' => 'required|date',
            'jumlah_tagihan' => 'required|numeric|min:0',
        ]);

        $kode = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);

        DB::table('pembayaran')->insert([
            'penyewaan_id' => $request->penyewaan_id,
            'kode_invoice' => $kode,
            'periode_mulai' => $request->periode_mulai,
            'periode_selesai' => $request->periode_selesai,
            'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
            'jumlah_tagihan' => $request->jumlah_tagihan,
            'status_bayar' => 'Belum Bayar',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.tagihan')->with('sukses', 'Tagihan berhasil dibuat.');
    }

    public function lunas($id)
    {
        DB::table('pembayaran')->where('id', $id)->update([
            'status_bayar' => 'Lunas',
            'tanggal_lunas' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.tagihan')->with('sukses', 'Tagihan ditandai Lunas.');
    }

    public function destroy($id)
    {
        DB::table('pembayaran')->where('id', $id)->delete();
        return redirect()->route('admin.tagihan')->with('sukses', 'Tagihan berhasil dihapus.');
    }
}
