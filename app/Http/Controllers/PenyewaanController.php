<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenyewaanController extends Controller
{
    public function index()
    {
        $adminId = Auth::id();
        $data = DB::table('penyewaan')
            ->join('penghuni', 'penyewaan.penghuni_id', '=', 'penghuni.id')
            ->join('kamar', 'penyewaan.kamar_id', '=', 'kamar.id')
            ->where('kamar.admin_id', $adminId)
            ->select('penyewaan.*', 'penghuni.nama as nama_penghuni', 'kamar.nomor_kamar')
            ->orderByDesc('penyewaan.id')
            ->get();

        return view('Penyewaan', compact('data'));
    }

    public function create()
    {
        $adminId = Auth::id();
        $penghuni = DB::table('penghuni')->where('admin_id', $adminId)->get();
        $kamar = DB::table('kamar')->where('admin_id', $adminId)->get();

        return view('Penyewaan_Form', compact('penghuni', 'kamar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penghuni_id' => 'required|exists:penghuni,id',
            'kamar_id' => 'required|exists:kamar,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_sewa' => 'required|string|max:20',
            'harga_sewa' => 'required|numeric|min:0',
        ]);

        DB::table('penyewaan')->insert([
            'penghuni_id' => $request->penghuni_id,
            'kamar_id' => $request->kamar_id,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jenis_sewa' => $request->jenis_sewa,
            'harga_sewa' => $request->harga_sewa,
            'status_sewa' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.penyewaan')->with('sukses', 'Data penyewaan berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        DB::table('penyewaan')->where('id', $id)->delete();
        return redirect()->route('admin.penyewaan')->with('sukses', 'Data penyewaan berhasil dihapus.');
    }
}
