<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DataMasterController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'departemen_id' => ['nullable', 'uuid'],
            'kelas_id' => ['nullable', 'uuid'],
            'cari' => ['nullable', 'string', 'max:100'],
        ]);
        $instansi = $request->user('bendahara')->instansiAktif()->orderBy('nama_departemen')->get();
        $unit = isset($filter['departemen_id']) ? $instansi->find($filter['departemen_id']) : $instansi->first();
        abort_if(isset($filter['departemen_id']) && !$unit, 404);
        $kelas = $unit ? Kelas::where('departemen_id', $unit->id)->orderBy('nama_rombel')->get() : collect();
        $kelasId = $filter['kelas_id'] ?? null;
        abort_if($kelasId && !$kelas->find($kelasId), 404);
        $cari = $filter['cari'] ?? '';
        $siswa = $unit ? Siswa::whereHas('kelas', fn (Builder $query) => $query->where('departemen_id', $unit->id))
            ->when($kelasId, fn (Builder $query) => $query->where('kelas_id', $kelasId))
            ->when(filled($cari), fn (Builder $query) => $query->where(fn (Builder $pilihan) => $pilihan
                ->where('nis', $cari)->orWhere('nama_lengkap', 'like', '%'.$cari.'%')))
            ->with('kelas.tahunAjaran')->orderBy('nama_lengkap')->orderBy('id')
            ->paginate(20, ['id', 'nis', 'nama_lengkap', 'kelas_id', 'status'])->withQueryString() : null;

        return view('bendahara.data-master', compact('instansi', 'unit', 'kelas', 'kelasId', 'cari', 'siswa'));
    }
}
