<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $adminId = Auth::id();

        $totalLunas = DB::table('pembayaran')
            ->join('penyewaan', 'pembayaran.penyewaan_id', '=', 'penyewaan.id')
            ->join('kamar', 'penyewaan.kamar_id', '=', 'kamar.id')
            ->where('kamar.admin_id', $adminId)
            ->where('pembayaran.status_bayar', 'Lunas')
            ->sum('pembayaran.jumlah_tagihan');

        $totalBelum = DB::table('pembayaran')
            ->join('penyewaan', 'pembayaran.penyewaan_id', '=', 'penyewaan.id')
            ->join('kamar', 'penyewaan.kamar_id', '=', 'kamar.id')
            ->where('kamar.admin_id', $adminId)
            ->where('pembayaran.status_bayar', 'Belum Bayar')
            ->sum('pembayaran.jumlah_tagihan');

        $riwayat = DB::table('pembayaran')
            ->join('penyewaan', 'pembayaran.penyewaan_id', '=', 'penyewaan.id')
            ->join('penghuni', 'penyewaan.penghuni_id', '=', 'penghuni.id')
            ->join('kamar', 'penyewaan.kamar_id', '=', 'kamar.id')
            ->where('kamar.admin_id', $adminId)
            ->select('pembayaran.*', 'penghuni.nama as nama_penghuni', 'kamar.nomor_kamar')
            ->orderByDesc('pembayaran.id')
            ->get();

        return view('Laporan', compact('totalLunas', 'totalBelum', 'riwayat'));
    }
}
