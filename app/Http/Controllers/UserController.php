<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Admin pemilik kode pada QR
    private function pemilik(string $kode): object
    {
        $admin = DB::table('users')->where('kode_daftar', $kode)->where('role', 'admin')->first();
        abort_if(! $admin, 404, 'QR Code sudah tidak berlaku. Minta QR terbaru ke pemilik kost.');

        return $admin;
    }

    public function formDaftar(string $kode)
    {
        return view('User_Daftar', ['kode' => $kode, 'pemilik' => $this->pemilik($kode)]);
    }

    public function daftar(Request $request, string $kode)
    {
        $admin = $this->pemilik($kode);

        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => ['required', 'max:20', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            'email' => 'required|email|max:150|unique:users,email',
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'alamat' => 'required|string|max:1000',
            'password' => 'required|min:8|confirmed',
        ], [
            'required' => ':attribute wajib diisi.',
            'email.unique' => 'Email sudah terdaftar. Silakan login.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh angka.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ], ['no_telepon' => 'Nomor telepon', 'jenis_kelamin' => 'Jenis kelamin']);

        $user = DB::transaction(function () use ($data, $admin) {
            $user = User::forceCreate([
                'nama' => $data['nama'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'user',
            ]);

            DB::table('penghuni')->insert([
                'admin_id' => $admin->id,
                'user_id' => $user->id,
                'nama' => $data['nama'],
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'alamat' => $data['alamat'],
                'status_pendaftaran' => 'Menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.beranda');
    }

    public function formLogin()
    {
        return view('User_Login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($data + ['role' => 'user'])) {
            $request->session()->regenerate();

            return redirect()->route('user.beranda');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    // Data penghuni yang sedang login dan sudah disetujui
    private function disetujui(): object
    {
        abort_unless(Auth::check() && Auth::user()->role === 'user', 403);
        $penghuni = DB::table('penghuni')->where('user_id', Auth::id())->first();
        abort_unless($penghuni && $penghuni->status_pendaftaran === 'Disetujui', 403, 'Pendaftaran belum disetujui.');

        return $penghuni;
    }

    // Kamar hanya boleh dari pemilik kost si penghuni, dan masih tersedia
    private function kamarTersedia(object $penghuni, int $id): object
    {
        $kamar = DB::table('kamar')->where('admin_id', $penghuni->admin_id)->where('status', 'Tersedia')->where('id', $id)->first();
        abort_if(! $kamar, 404, 'Kamar tidak tersedia.');

        return $kamar;
    }

    public function beranda()
    {
        if (! Auth::check() || Auth::user()->role !== 'user') {
            return redirect()->route('user.login');
        }

        $penghuni = DB::table('penghuni')->where('user_id', Auth::id())->first();
        $daftar = [];

        if ($penghuni && $penghuni->status_pendaftaran === 'Disetujui') {
            $daftar = DB::table('kamar')->where('admin_id', $penghuni->admin_id)->where('status', 'Tersedia')
                ->orderBy('nomor_kamar')->get()
                ->map(fn ($k) => (new KamarController)->tampilan($k))->all();
        }

        // Tombol saringan hanya berisi fasilitas yang memang ada
        $saringan = [];
        foreach ($daftar as $kamar) {
            foreach ($kamar['fasilitas'] as [$ikon, $nama]) {
                $saringan[$nama] = $ikon;
            }
        }

        return view('User_Beranda', ['user' => Auth::user(), 'penghuni' => $penghuni, 'daftar' => $daftar, 'saringan' => $saringan]);
    }

    public function kamar(int $id)
    {
        $penghuni = $this->disetujui();
        $kamar = $this->kamarTersedia($penghuni, $id);

        return view('User_Kamar', [
            'kamar' => (new KamarController)->tampilan($kamar),
            'dipilih' => $penghuni->kamar_id === $kamar->id,
        ]);
    }

    public function pilih(int $id)
    {
        $penghuni = $this->disetujui();
        $kamar = $this->kamarTersedia($penghuni, $id);

        DB::table('penghuni')->where('id', $penghuni->id)->update(['kamar_id' => $kamar->id, 'updated_at' => now()]);

        return redirect()->route('user.beranda')->with('success', "Kamar {$kamar->nomor_kamar} dipilih.");
    }

    public function batal()
    {
        $penghuni = $this->disetujui();
        DB::table('penghuni')->where('id', $penghuni->id)->update(['kamar_id' => null, 'updated_at' => now()]);

        return redirect()->route('user.beranda')->with('success', 'Pilihan kamar dibatalkan.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.login');
    }
}
