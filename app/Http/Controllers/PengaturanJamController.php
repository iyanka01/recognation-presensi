<?php

namespace App\Http\Controllers;

use App\Http\Requests\PengaturanJam\StorePengaturanJamRequest;
use App\Http\Requests\PengaturanJam\UpdatePengaturanJamRequest;
use App\Models\PengaturanJam;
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

    public function index()
    {
        $departemenId = DepartemenScopeService::currentDepartemenId();
        $data = $this->pengaturanJamService->getMatrixData($departemenId);
        $data['fixedTarget'] = $departemenId ? 'dep_'.$departemenId : null;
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

        return redirect()->route('jam-absensi.index')->with('success', "Jadwal jam absensi hari {$hari} berhasil dihapus (dijadikan libur)!");
    }

    private function authorizeSchedule(PengaturanJam $jam): void
    {
        $departemenId = DepartemenScopeService::currentDepartemenId();
        abort_if($departemenId && ($jam->tipe !== 'departemen' || $jam->departemen_id !== $departemenId), 403);
    }
}
