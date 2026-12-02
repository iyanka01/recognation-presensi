<?php

namespace App\Http\Controllers\Ponpes\Pengajar;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use App\Models\Guru;
use App\Services\Security\DepartemenScopeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengajarController extends Controller
{
    public function index(Request $request)
    {
        $departemen = $request->validate([
            'departemen' => $request->input('departemen') === 'tanpa-departemen'
                ? 'in:tanpa-departemen' : 'nullable|uuid|exists:departemen,id',
        ])['departemen'] ?? null;
        $departemens = Departemen::orderBy('nama_departemen')->get();
        $pengajar = DB::table('ponpes_pengajar')->leftJoin('guru', 'guru.id', '=', 'ponpes_pengajar.guru_id')
            ->select('ponpes_pengajar.id', 'guru_id')
            ->selectRaw('COALESCE(guru.nama_lengkap, ponpes_pengajar.nama) as nama_lengkap')
            ->orderBy('nama_lengkap')->get();
        $pilihan = $departemen
            ? $this->guruUntukDepartemen($departemen)
                ->whereNotIn('id', $pengajar->pluck('guru_id')->filter())->orderBy('nama_lengkap')->get(['id', 'nama_lengkap'])
            : collect();

        return view('ponpes.pengajar.index', compact('departemen', 'departemens', 'pengajar', 'pilihan'));
    }

    private function guruUntukDepartemen(string $departemen): Builder
    {
        $guru = Guru::query();
        if ($departemen === 'tanpa-departemen') {
            $kelasBerunit = fn (Builder $kelas) => $kelas->whereNotNull('departemen_id');

            return $guru->whereNull('departemen_id')->whereDoesntHave('departemens')
                ->whereDoesntHave('jadwalPelajaran.kelas', $kelasBerunit)
                ->whereDoesntHave('kelas', $kelasBerunit);
        }

        $kelasSeunit = fn (Builder $kelas) => $kelas->where('departemen_id', $departemen);

        return $guru->where(function (Builder $query) use ($departemen, $kelasSeunit) {
            DepartemenScopeService::applyGuruDepartemenFilter($query, $departemen)
                ->orWhereHas('jadwalPelajaran.kelas', $kelasSeunit)
                ->orWhereHas('kelas', $kelasSeunit);
        });
    }

    public function store(Request $request)
    {
        $data = $request->validate(['guru_id' => 'required|uuid|exists:guru,id']);
        $guru = Guru::findOrFail($data['guru_id']);
        DB::table('ponpes_pengajar')->insertOrIgnore($data + ['nama' => $guru->nama_lengkap, 'created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Pengajar ditambahkan.');
    }

    public function destroy(int $pengajar)
    {
        if (DB::table('ponpes_jadwal')->where('pengajar_id', $pengajar)->exists()) {
            return back()->withErrors(['pengajar' => 'Pengajar masih memiliki jadwal Ponpes.']);
        }

        DB::table('ponpes_pengajar')->where('id', $pengajar)->delete();

        return back()->with('success', 'Pengajar dikeluarkan.');
    }
}
