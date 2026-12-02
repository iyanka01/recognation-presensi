<?php

namespace App\Http\Controllers;

use App\Http\Requests\Izin\StoreAdminIzinRequest;
use App\Services\Izin\IzinService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class IzinController extends Controller
{
    protected IzinService $izinService;

    public function __construct(IzinService $izinService)
    {
        $this->izinService = $izinService;
    }

    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        return view('izin.index', $this->izinService->getAdminData($tanggal));
    }

    public function store(StoreAdminIzinRequest $request)
    {
        $validated = $request->validated();
        $parts = explode('|', $validated['user_id']);
        if (count($parts) !== 2) {
            return redirect()->back()->with('error', 'Format user tidak valid.');
        }

        $userType = $parts[0];
        $userId = $parts[1];
        $this->izinService->ensureAdminTarget($userType, $userId);

        $mulai = Carbon::parse($validated['tanggal_mulai']);
        $selesai = Carbon::parse($validated['tanggal_selesai']);
        if ($mulai->diffInDays($selesai) > 30) {
            return redirect()->back()->with('error', 'Rentang tanggal maksimal adalah 30 hari.');
        }

        $berhasil = $this->izinService->recordIzinMultiDays(
            $userType,
            $userId,
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai'],
            $validated['status'],
            $validated['keterangan'] ?? '',
            null,
            'approved',
            'Dicatat langsung oleh Admin'
        );

        return redirect()->route('izin.index')->with('success', "Berhasil mencatat $berhasil hari perizinan/ketidakhadiran.");
    }

    public function approve($id)
    {
        $izin = $this->izinService->findAdminIzin($id);
        $this->izinService->approve($izin);

        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil DISETUJUI.');
    }

    public function reject(Request $request, $id)
    {
        $izin = $this->izinService->findAdminIzin($id);
        $this->izinService->reject($izin, $request->input('catatan_approval'));

        return redirect()->route('izin.index')->with('success', 'Pengajuan izin berhasil DITOLAK.');
    }

    public function destroy($id)
    {
        $izin = $this->izinService->findAdminIzin($id);
        $this->izinService->delete($izin);

        return redirect()->route('izin.index')->with('success', 'Data perizinan berhasil dihapus.');
    }
}
