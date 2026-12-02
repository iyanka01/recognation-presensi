<?php

namespace App\Http\Controllers\Ponpes\Kelas;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasController extends Controller
{
    public function data(Request $request)
    {
        $cari = $request->validate(['cari' => 'nullable|string|max:100'])['cari'] ?? '';
        $jumlahAnggota = DB::table('ponpes_anggota_kelas')->select('kelas_id')
            ->selectRaw('COUNT(*) as jumlah')->groupBy('kelas_id');
        $kelasPonpes = DB::table('ponpes_kelas as kelas')
            ->leftJoinSub($jumlahAnggota, 'anggota', 'anggota.kelas_id', '=', 'kelas.id')
            ->orderBy('kelas.nama')->get(['kelas.id', 'kelas.nama', 'anggota.jumlah']);

        $kelasTerisi = $kelasPonpes->where('jumlah', '>', 0)->count();
        $hasil = $cari === '' ? $kelasPonpes : $kelasPonpes->filter(
            fn ($kelas) => str_contains(mb_strtolower($kelas->nama), mb_strtolower($cari))
        );

        return view('ponpes.kelas.data', compact('kelasPonpes', 'kelasTerisi', 'hasil', 'cari'));
    }

    public function index(Request $request)
    {
        $pilihan = $request->validate([
            'pondok' => 'nullable|integer|exists:ponpes_kelas,id',
            'departemen' => 'nullable|uuid',
            'kelas' => 'nullable|uuid',
            'cari' => 'nullable|string|max:100',
        ]);
        $kelasPonpes = DB::table('ponpes_kelas')->orderBy('nama')->get();
        $pondok = $pilihan['pondok'] ?? $kelasPonpes->first()?->id;
        $departemen = $pilihan['departemen'] ?? null;
        $kelas = $pilihan['kelas'] ?? null;
        $cari = $pilihan['cari'] ?? '';
        $departemens = Departemen::orderBy('nama_departemen')->get();
        $kelasSekolah = $departemen ? Kelas::where('departemen_id', $departemen)->orderBy('nama_rombel')->get() : collect();
        $anggota = $pondok ? Siswa::whereIn('id', DB::table('ponpes_anggota_kelas')->select('siswa_id')
            ->where('kelas_id', $pondok))->with('kelas.departemen')->orderBy('nama_lengkap')->get() : collect();
        $siswa = $kelasSekolah->contains('id', $kelas)
            ? Siswa::where('kelas_id', $kelas)->whereNotIn('id', $anggota->modelKeys())->orderBy('nama_lengkap')->get()
            : collect();
        $jumlahAnggota = $anggota->count();
        if ($cari !== '') {
            $anggota = $anggota->filter(fn (Siswa $item) => str_contains(mb_strtolower($item->nama_lengkap), mb_strtolower($cari))
                || str_contains((string) $item->nis, $cari));
        }

        return view('ponpes.kelas.index', compact('kelasPonpes', 'pondok', 'departemen', 'kelas', 'departemens', 'kelasSekolah', 'anggota', 'siswa', 'cari', 'jumlahAnggota'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:150|unique:ponpes_kelas']);
        DB::table('ponpes_kelas')->insert($data + ['created_at' => now(), 'updated_at' => now()]);

        return redirect()->route('ponpes.kelas.data')->with('success', 'Kelas dibuat.');
    }

    public function update(Request $request, int $kelas)
    {
        abort_unless(DB::table('ponpes_kelas')->where('id', $kelas)->exists(), 404);
        $data = $request->validate(['nama' => 'required|string|max:150|unique:ponpes_kelas,nama,'.$kelas]);
        DB::table('ponpes_kelas')->where('id', $kelas)->update($data + ['updated_at' => now()]);

        return back()->with('success', 'Nama kelas diperbarui.');
    }

    public function add(Request $request, int $kelas)
    {
        $data = $request->validate(['siswa_id' => 'required|uuid|exists:siswa,id']);
        $this->addMembers($kelas, [$data['siswa_id']]);

        return back();
    }

    public function addMany(Request $request, int $kelas)
    {
        $data = $request->validate([
            'siswa_ids' => ['required', 'array', 'list', 'min:1'],
            'siswa_ids.*' => ['required', 'uuid', 'distinct', 'exists:siswa,id'],
        ], [
            'siswa_ids.required' => 'Centang minimal satu siswa.',
            'siswa_ids.*.exists' => 'Salah satu siswa yang dipilih sudah tidak tersedia.',
        ]);
        $jumlah = $this->addMembers($kelas, $data['siswa_ids']);

        return back()->with('success', $jumlah > 0
            ? "{$jumlah} siswa ditambahkan ke kelas Ponpes."
            : 'Semua siswa yang dipilih sudah terdaftar di kelas Ponpes.');
    }

    private function addMembers(int $kelas, array $siswaIds): int
    {
        return DB::transaction(function () use ($kelas, $siswaIds) {
            abort_unless(DB::table('ponpes_kelas')->where('id', $kelas)->lockForUpdate()->first(), 404);
            $jumlah = 0;
            foreach (array_chunk($siswaIds, 300) as $ids) {
                $jumlah += DB::table('ponpes_anggota_kelas')->insertOrIgnore(
                    array_map(fn (string $id) => ['kelas_id' => $kelas, 'siswa_id' => $id], $ids)
                );
            }

            return $jumlah;
        });
    }

    public function remove(int $kelas, string $siswa)
    {
        DB::transaction(function () use ($kelas, $siswa) {
            abort_unless(DB::table('ponpes_kelas')->where('id', $kelas)->lockForUpdate()->first(), 404);
            DB::table('ponpes_anggota_kelas')->where(['kelas_id' => $kelas, 'siswa_id' => $siswa])->delete();
        });

        return back();
    }
}
