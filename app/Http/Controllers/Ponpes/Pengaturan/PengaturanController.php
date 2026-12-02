<?php

namespace App\Http\Controllers\Ponpes\Pengaturan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = DB::table('ponpes_pengaturan')->find(1);
        $libur = DB::table('ponpes_hari_libur')->orderBy('tanggal')->orderBy('hari')->get();

        return view('ponpes.pengaturan.index', compact('pengaturan', 'libur'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:150',
            'alamat' => 'nullable|string|max:2000',
            'penandatangan' => 'nullable|string|max:150',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ]);
        unset($data['logo']);
        $this->simpan($data, 'logo', $request->file('logo'));

        return back()->with('success', 'Profil Ponpes disimpan.');
    }

    public function updateLogin(Request $request)
    {
        $request->validate([
            'latar_login' => 'required_unless:hapus_latar,1|prohibited_if:hapus_latar,1|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_latar' => 'nullable|boolean',
        ], [
            'latar_login.required_unless' => 'Pilih foto latar terlebih dahulu.',
            'latar_login.max' => 'Ukuran foto maksimal 2 MB.',
            'latar_login.image' => 'Pilih berkas gambar.',
            'latar_login.mimes' => 'Gunakan gambar JPEG, PNG, atau WebP.',
        ]);
        $this->simpan([], 'latar_login', $request->file('latar_login'), $request->boolean('hapus_latar'), 'assets/ponpes/login');

        return redirect()->to(route('ponpes.pengaturan.index').'#tampilan-login')->with('success', 'Tampilan login Ponpes disimpan.');
    }

    public function updateKop(Request $request)
    {
        $data = $request->validate([
            'nama_yayasan' => 'nullable|string|max:150',
            'nama_kop' => 'nullable|string|max:150',
            'alamat_kop' => 'nullable|string|max:2000',
            'tempat' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:200',
            'penandatangan' => 'nullable|string|max:150',
            'jabatan_penandatangan' => 'nullable|string|max:100',
            'nip_penandatangan' => 'nullable|string|max:50',
            'logo_yayasan' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'hapus_logo_yayasan' => 'nullable|boolean',
        ]);
        $hapus = $request->boolean('hapus_logo_yayasan');
        unset($data['logo_yayasan'], $data['hapus_logo_yayasan']);
        $this->simpan($data, 'logo_yayasan', $request->file('logo_yayasan'), $hapus);

        return redirect()->to(route('ponpes.pengaturan.index').'#kop-surat')->with('success', 'Kop surat Ponpes disimpan.');
    }

    private function simpan(array $data, string $kolomLogo, ?\Illuminate\Http\UploadedFile $file, bool $hapusLogo = false, string $folder = 'ponpes'): void
    {
        $logo = $file?->store($folder, 'public');
        if ($logo === false) {
            throw \Illuminate\Validation\ValidationException::withMessages([$kolomLogo => 'Gambar gagal disimpan.']);
        }
        if ($logo || $hapusLogo) {
            $data[$kolomLogo] = $logo;
        }
        if ($data === []) {
            return;
        }

        try {
            $lama = DB::transaction(function () use ($data, $kolomLogo) {
                $query = DB::table('ponpes_pengaturan');
                $lama = (clone $query)->where('id', 1)->lockForUpdate()->first()?->{$kolomLogo};
                $query->upsert([['id' => 1] + $data + ['nama' => 'Pondok Pesantren']], ['id'], array_keys($data));

                return $lama;
            }, 3);
        } catch (\Throwable $e) {
            if ($logo) {
                Storage::disk('public')->delete($logo);
            }
            throw $e;
        }

        if (($logo || $hapusLogo) && $lama && $lama !== $logo) {
            Storage::disk('public')->delete($lama);
        }
    }

    public function tambahLibur(Request $request)
    {
        $data = $request->validate([
            'tipe' => 'required|in:tanggal,hari',
            'tanggal' => ['exclude_unless:tipe,tanggal', 'required', 'date_format:Y-m-d', Rule::unique('ponpes_hari_libur')],
            'hari' => ['exclude_unless:tipe,hari', 'required', 'integer', 'between:1,7', Rule::unique('ponpes_hari_libur')],
            'keterangan' => 'required|string|max:255',
        ]);
        unset($data['tipe']);
        DB::table('ponpes_hari_libur')->insert($data);

        return back()->with('success', 'Hari libur ditambahkan.');
    }

    public function hapusLibur(int $libur)
    {
        DB::table('ponpes_hari_libur')->where('id', $libur)->delete();

        return back()->with('success', 'Hari libur dihapus.');
    }
}
