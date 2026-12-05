<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengaturanJam\StorePengaturanJamRequest;
use App\Http\Requests\PengaturanJam\UpdatePengaturanJamRequest;
use App\Models\HariLibur;
use App\Models\PengaturanJam;
use Carbon\Carbon;
use App\Services\PengaturanJam\PengaturanJamService;
use App\Services\Security\DepartemenScopeService;
use Illuminate\Http\Request;

class PengaturanJamController extends Controller
{
    protected PengaturanJamService $pengaturanJamService;

    public function __construct(PengaturanJamService $pengaturanJamService)
    {
        $this->pengaturanJamService = $pengaturanJamService;
    }

    public function index(Request $request)
    {
        $filter = $request->validate([
            'pekan' => ['nullable', 'date_format:Y-m-d'],
            'target' => ['nullable', 'string', 'max:80'],
        ]);
        $departemenId = DepartemenScopeService::currentDepartemenId();
        $data = $this->pengaturanJamService->getMatrixData($departemenId);
        $data['fixedTarget'] = $departemenId ? 'dep_'.$departemenId : null;
        $target = $filter['target'] ?? 'guru';
        $data['selectedTarget'] = $data['fixedTarget']
            ?? (in_array($target, array_column($data['allTargets'], 'id'), true) ? $target : 'guru');

        $awalPekan = Carbon::parse($filter['pekan'] ?? today())->startOfWeek(Carbon::MONDAY);
        $akhirPekan = $awalPekan->copy()->addDays(6);
        $targetDepartemen = str_starts_with($data['selectedTarget'], 'dep_') ? substr($data['selectedTarget'], 4) : null;
        $libur = HariLibur::getHolidayMapInRange($awalPekan, $akhirPekan, $targetDepartemen);
        $data['awalPekan'] = $awalPekan;
        $data['akhirPekan'] = $akhirPekan;
        $data['kalenderJadwal'] = [];
        foreach ($data['hariList'] as $offset => $hari) {
            $tanggal = $awalPekan->copy()->addDays($offset);
            $tanggalDb = $tanggal->toDateString();
            $data['kalenderJadwal'][$hari] = [
                'tanggal' => $tanggalDb,
                'label' => $tanggal->locale('id')->isoFormat('D MMM'),
                'libur' => array_key_exists($tanggalDb, $libur),
                'keterangan' => $libur[$tanggalDb] ?? null,
            ];
        }

        return view('jam-absensi.index', $data);
    }

    public function store(StorePengaturanJamRequest $request)
    {
        $data = $request->validated();
        $departemenId = DepartemenScopeService::currentDepartemenId();
        if ($departemenId) {
            abort_unless($data['target_id'] === 'dep_'.$departemenId, 403);
            unset($data['copy_to_departemens'], $data['copy_to_classes']);
        }
        try {
            $this->pengaturanJamService->saveSchedule($data);
            return redirect()->route('jam-absensi.index')->with('success', 'Pengaturan jam absensi berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(UpdatePengaturanJamRequest $request, $id)
    {
        $jam = PengaturanJam::findOrFail($id);
        $this->authorizeSchedule($jam);
        $this->pengaturanJamService->updateSchedule($jam, $request->validated());

        return redirect()->route('jam-absensi.index')->with('success', "Jam absensi hari {$jam->hari} berhasil diperbarui!");
    }

    public function destroy($id)
    {
        $jam = PengaturanJam::findOrFail($id);
        $this->authorizeSchedule($jam);
        $hari = $jam->hari;
        $this->pengaturanJamService->deleteSchedule($jam);

        return redirect()->route('jam-absensi.index')->with('success', "Jadwal jam absensi hari {$hari} berhasil dihapus.");
    }

    private function authorizeSchedule(PengaturanJam $jam): void
    {
        $departemenId = DepartemenScopeService::currentDepartemenId();
        abort_if($departemenId && ($jam->tipe !== 'departemen' || $jam->departemen_id !== $departemenId), 403);
    }
}
