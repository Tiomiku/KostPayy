<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class KamarController extends Controller
{
    // Pilihan fasilitas => nama ikon Bootstrap Icons
    private const FASILITAS = [
        'AC' => 'snow',
        'WiFi' => 'wifi',
        'Tempat tidur' => 'moon-stars',
        'Kasur, bantal, dan selimut' => 'cloud',
        'Lemari' => 'archive',
        'Meja belajar' => 'pencil-square',
        'Rak buku' => 'book',
        'Laci penyimpanan' => 'inboxes',
        'Kamar mandi dalam' => 'droplet',
        'Kipas angin' => 'fan',
    ];

    // Fasilitas berlistrik => saran biaya tambahan per bulan (bisa diubah admin di form)
    private const BIAYA_LISTRIK = ['AC' => 150000, 'WiFi' => 50000, 'Kipas angin' => 20000];

    private const STATUS = ['Tersedia', 'Terisi', 'Perbaikan'];

    private const FOTO_DEFAULT = 'image/kamar-1.jpg';

    private function admin()
    {
        $admin = Auth::user();
        abort_unless($admin->role === 'admin', 403);

        return $admin;
    }

    // Admin hanya bisa membuka kamar miliknya sendiri
    private function cari(int $id): object
    {
        $kamar = DB::table('kamar')->where('admin_id', $this->admin()->id)->where('id', $id)->first();
        abort_if(! $kamar, 404);

        return $kamar;
    }

    public function tampilan(object $k): array
    {
        $dipilih = json_decode($k->fasilitas ?? '', true) ?: [];

        return [
            'id' => $k->id,
            'nama' => 'Kamar '.$k->nomor_kamar,
            'tipe' => $k->tipe_kamar,
            'tampil3d' => (bool) ($k->tampil_3d ?? false),
            'foto' => $k->foto ?: self::FOTO_DEFAULT,
            'status' => $k->status,
            'harga_bulanan' => $k->harga_bulanan,
            'rincian' => json_decode($k->rincian_harga ?? '', true) ?: null,
            'deskripsi' => [['card-text', $k->deskripsi ?: 'Belum ada deskripsi.']],
            'fasilitas' => array_map(fn ($nama) => [self::FASILITAS[$nama] ?? 'check2', $nama], $dipilih),
        ];
    }

    // Contoh yang tampil sebelum admin punya data kamar
    private function contoh(): array
    {
        return [
            'id' => null,
            'nama' => 'Kamar 1',
            'tipe' => 'Contoh',
            'tampil3d' => true,
            'foto' => self::FOTO_DEFAULT,
            'status' => 'Tersedia',
            'harga_bulanan' => null,
            'rincian' => null,
            'deskripsi' => [
                ['house-door', 'Kamar berperabot lengkap dan siap ditempati.'],
                ['snow', 'Dilengkapi AC dan WiFi agar tetap nyaman saat belajar dan istirahat.'],
                ['book', 'Sudut belajar dengan meja dan rak buku.'],
            ],
            'fasilitas' => array_map(
                fn ($nama) => [self::FASILITAS[$nama], $nama],
                ['AC', 'WiFi', 'Tempat tidur', 'Kasur, bantal, dan selimut', 'Laci penyimpanan', 'Meja belajar', 'Rak buku', 'Lemari']
            ),
        ];
    }

    public function index()
    {
        $admin = $this->admin();
        $daftar = DB::table('kamar')->where('admin_id', $admin->id)->orderBy('nomor_kamar')->get()
            ->map(fn ($k) => $this->tampilan($k))->all();

        // Kamar 1 default tetap tampil selama belum ada data bernomor 1
        $adaNomorSatu = DB::table('kamar')->where('admin_id', $admin->id)->where('nomor_kamar', '1')->exists();
        if (! $adaNomorSatu) {
            array_unshift($daftar, $this->contoh());
        }

        return view('Kamar', ['admin' => $admin, 'daftar' => $daftar]);
    }

    public function showContoh()
    {
        return view('Kamar_Detail', ['admin' => $this->admin(), 'kamar' => $this->contoh()]);
    }

    public function show(int $id)
    {
        return view('Kamar_Detail', ['admin' => $this->admin(), 'kamar' => $this->tampilan($this->cari($id))]);
    }

    private function form(?object $kamar)
    {
        // Nomor berikutnya, mulai dari 2 karena nomor 1 dipakai Kamar 1 default
        $terbesar = DB::table('kamar')->where('admin_id', $this->admin()->id)->pluck('nomor_kamar')
            ->filter(fn ($n) => ctype_digit((string) $n))
            ->map(fn ($n) => (int) $n)
            ->max();

        return view('Kamar_Form', [
            'nomorBerikutnya' => max((int) $terbesar, 1) + 1,
            'admin' => $this->admin(),
            'kamar' => $kamar,
            'pilihan' => self::FASILITAS,
            'daftarStatus' => self::STATUS,
            'biayaListrik' => self::BIAYA_LISTRIK,
            'rincian' => json_decode($kamar->rincian_harga ?? '', true) ?: [],
            'dipilih' => json_decode($kamar->fasilitas ?? '', true) ?: [],
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        return $this->form($this->cari($id));
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'nomor_kamar' => ['required', 'string', 'max:20',
                Rule::unique('kamar', 'nomor_kamar')->where('admin_id', $this->admin()->id)->ignore($id)],
            'tipe_kamar' => 'required|string|max:50',
            'harga_bulanan' => 'required|numeric|min:0|max:9999999999',
            'harga_dasar' => 'required|numeric|min:0|max:9999999999',
            'biaya' => 'nullable|array',
            'biaya.*' => 'nullable|numeric|min:0|max:9999999999',
            'status' => ['required', Rule::in(self::STATUS)],
            'deskripsi' => 'nullable|string|max:1000',
            'fasilitas' => 'nullable|array',
            'fasilitas.*' => [Rule::in(array_keys(self::FASILITAS))],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah dipakai.',
            'numeric' => ':attribute harus berupa angka.',
            'image' => 'Foto harus berupa gambar.',
            'mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Ukuran maksimal 2 MB.',
        ], [
            'nomor_kamar' => 'Nomor kamar',
            'tipe_kamar' => 'Tipe kamar',
            'harga_bulanan' => 'Harga bulanan',
            'harga_dasar' => 'Harga dasar',
            'biaya.*' => 'Biaya tambahan',
        ]);

        $data['fasilitas'] = json_encode(array_values($data['fasilitas'] ?? []));
        unset($data['foto']);

        // Simpan rincian hanya untuk fasilitas berlistrik yang dicentang
        $dipilih = array_intersect_key(self::BIAYA_LISTRIK, array_flip(json_decode($data['fasilitas'], true)));
        $biaya = [];
        foreach (array_keys($dipilih) as $nama) {
            $biaya[$nama] = (int) ($data['biaya'][$nama] ?? 0);
        }
        $data['rincian_harga'] = json_encode(['dasar' => (int) $data['harga_dasar'], 'biaya' => $biaya]);
        unset($data['harga_dasar'], $data['biaya']);
        $data['tampil_3d'] = $request->boolean('tampil_3d');

        if ($file = $request->file('foto')) {
            $nama = $file->hashName();
            $file->move(public_path('image/kamar'), $nama);
            $data['foto'] = 'image/kamar/'.$nama;
        }

        return $data;
    }

    private function hapusFoto(?string $foto): void
    {
        if ($foto && str_starts_with($foto, 'image/kamar/')) {
            File::delete(public_path($foto));
        }
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::table('kamar')->insert($data + [
            'harga_tahunan' => 0, // sewa tahunan tidak dipakai
            'admin_id' => $this->admin()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.kamar')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $lama = $this->cari($id);
        $data = $this->validasi($request, $id);

        DB::table('kamar')->where('id', $lama->id)->update($data + ['updated_at' => now()]);

        if (isset($data['foto'])) {
            $this->hapusFoto($lama->foto);
        }

        return redirect()->route('admin.kamar.detail', $id)->with('success', 'Perubahan disimpan.');
    }

    public function destroy(int $id)
    {
        $kamar = $this->cari($id);

        // Jangan hapus kamar yang punya riwayat penyewaan
        if (Schema::hasColumn('penyewaan', 'kamar_id')
            && DB::table('penyewaan')->where('kamar_id', $kamar->id)->exists()) {
            return back()->with('error', 'Kamar tidak bisa dihapus karena punya riwayat penyewaan.');
        }

        DB::table('kamar')->where('id', $kamar->id)->delete();
        $this->hapusFoto($kamar->foto);

        return redirect()->route('admin.kamar')->with('success', 'Kamar dihapus.');
    }
}
