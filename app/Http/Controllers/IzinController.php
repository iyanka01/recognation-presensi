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
        $filter = $request->validate([
            'tipe' => ['nullable', 'in:siswa,pegawai'],
            'tanggal' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $tipe = $filter['tipe'] ?? null;
        $tanggal = $filter['tanggal'] ?? Carbon::today()->toDateString();

        return view('izin.index', $this->izinService->getAdminData($tanggal, $this->userType($tipe)) + compact('tipe'));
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
        $this->ensureTipe($request, $userType);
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

        return $this->kembali($request, $mulai->toDateString())->with('success', "Berhasil mencatat $berhasil hari perizinan/ketidakhadiran.");
    }

    public function approve(Request $request, $id)
    {
        $izin = $this->izinService->findAdminIzin($id);
        $this->ensureTipe($request, $izin->user_type);
        $this->izinService->approve($izin);

        return $this->kembali($request, $izin->tanggal)->with('success', 'Pengajuan izin berhasil DISETUJUI.');
    }

    public function reject(Request $request, $id)
    {
        $izin = $this->izinService->findAdminIzin($id);
        $this->ensureTipe($request, $izin->user_type);
        $this->izinService->reject($izin, $request->input('catatan_approval'));

        return $this->kembali($request, $izin->tanggal)->with('success', 'Pengajuan izin berhasil DITOLAK.');
    }

    public function destroy(Request $request, $id)
    {
        $izin = $this->izinService->findAdminIzin($id);
        $this->ensureTipe($request, $izin->user_type);
        $this->izinService->delete($izin);

        return $this->kembali($request, $izin->tanggal)->with('success', 'Data perizinan berhasil dihapus.');
    }

    private function userType(mixed $tipe): ?string
    {
        return match ($tipe) {
            'siswa' => 'siswa',
            'pegawai' => 'guru',
            default => null,
        };
    }

    private function ensureTipe(Request $request, string $userType): void
    {
        $tipe = $request->query('tipe');
        abort_if($tipe !== null && $this->userType($tipe) !== $userType, 404);
    }

    private function kembali(Request $request, string $tanggal)
    {
        $tipe = $request->query('tipe');

        return redirect()->route('izin.index', $tipe ? ['tipe' => $tipe, 'tanggal' => $tanggal] : []);
    }
}