<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        abort_unless($admin->role === 'admin', 403);

        // Hanya menghitung data milik admin yang sedang login
        $hitung = fn (string $tabel) => Schema::hasColumn($tabel, 'admin_id')
            ? DB::table($tabel)->where('admin_id', $admin->id)->count()
            : 0;

        $sekarang = now('Asia/Jakarta');
        $sapaan = match (true) {
            $sekarang->hour < 11 => 'Selamat pagi',
            $sekarang->hour < 15 => 'Selamat siang',
            $sekarang->hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return view('Admin_Dashboard', [
            'admin' => $admin,
            'sapaan' => $sapaan,
            'tanggal' => $sekarang->locale('id')->translatedFormat('l, d F Y'),
            'totalKamar' => $hitung('kamar'),
            'totalPenghuni' => $hitung('penghuni'),
        ]);
    }
}
