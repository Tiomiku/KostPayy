<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PenghuniController extends Controller
{
    private const STATUS = ['Menunggu', 'Disetujui', 'Ditolak'];

    private function admin()
    {
        $admin = Auth::user();
        abort_unless($admin->role === 'admin', 403);

        return $admin;
    }

    // Semua query dibatasi pada data milik admin yang login
    private function milikSaya()
    {
        return DB::table('penghuni')->where('admin_id', $this->admin()->id);
    }

    private function cari(int $id): object
    {
        $penghuni = $this->milikSaya()->where('id', $id)->first();
        abort_if(! $penghuni, 404);

        return $penghuni;
    }

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $status = (string) $request->query('status');

        $daftar = $this->milikSaya()
            ->when($cari !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('no_telepon', 'like', "%{$cari}%")))
            ->when(in_array($status, self::STATUS), fn ($q) => $q->where('status_pendaftaran', $status))
            ->select('penghuni.*')
            ->selectSub(DB::table('kamar')->select('nomor_kamar')->whereColumn('kamar.id', 'penghuni.kamar_id'), 'kamar_dipilih')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('Penghuni', [
            'admin' => $this->admin(),
            'daftar' => $daftar,
            'cari' => $cari,
            'status' => $status,
            'daftarStatus' => self::STATUS,
        ]);
    }

    private function form(?object $penghuni)
    {
        return view('Penghuni_Form', [
            'admin' => $this->admin(),
            'penghuni' => $penghuni,
            'daftarStatus' => self::STATUS,
        ]);
    }

    public function qr()
    {
        $admin = $this->admin();

        if (! $admin->kode_daftar) {
            $admin->forceFill(['kode_daftar' => Str::random(32)])->save();
        }

        return view('Penghuni_QR', ['admin' => $admin, 'link' => route('user.daftar', $admin->kode_daftar)]);
    }

    public function qrUlang()
    {
        $this->admin()->forceFill(['kode_daftar' => Str::random(32)])->save();

        return redirect()->route('admin.penghuni.qr')->with('success', 'QR baru dibuat.');
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        return $this->form($this->cari($id));
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:120',
            'no_telepon' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            'email' => 'nullable|email|max:150',
            'jenis_kelamin' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'alamat' => 'nullable|string|max:1000',
            'status_pendaftaran' => ['required', Rule::in(self::STATUS)],
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email belum benar.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh angka, contoh 081234567890.',
        ], [
            'nama' => 'Nama',
            'no_telepon' => 'Nomor telepon',
        ]);
    }

    public function store(Request $request)
    {
        DB::table('penghuni')->insert($this->validasi($request) + [
            'admin_id' => $this->admin()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.penghuni')->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $lama = $this->cari($id);
        DB::table('penghuni')->where('id', $lama->id)->update($this->validasi($request) + ['updated_at' => now()]);

        return redirect()->route('admin.penghuni')->with('success', 'Perubahan disimpan.');
    }

    public function status(Request $request, int $id)
    {
        $data = $request->validate(['status_pendaftaran' => ['required', Rule::in(self::STATUS)]]);
        $penghuni = $this->cari($id);

        DB::table('penghuni')->where('id', $penghuni->id)->update($data + ['updated_at' => now()]);

        return back()->with('success', "Status {$penghuni->nama} menjadi {$data['status_pendaftaran']}.");
    }

    public function destroy(int $id)
    {
        $penghuni = $this->cari($id);

        if (Schema::hasColumn('penyewaan', 'penghuni_id')
            && DB::table('penyewaan')->where('penghuni_id', $penghuni->id)->exists()) {
            return back()->with('error', 'Penghuni tidak bisa dihapus karena punya riwayat penyewaan.');
        }

        DB::table('penghuni')->where('id', $penghuni->id)->delete();

        // Hapus juga akun loginnya, agar email bisa dipakai mendaftar lagi
        if (! empty($penghuni->user_id)) {
            DB::table('users')->where('id', $penghuni->user_id)->where('role', 'user')->delete();
        }

        return back()->with('success', 'Data penghuni dihapus.');
    }
}
