<?php

namespace App\Http\Controllers;

use App\Http\Requests\Izin\StoreSiswaIzinRequest;
use App\Models\PengaturanLembaga;
use App\Models\Presensi;
use App\Services\Izin\IzinService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SiswaIzinController extends Controller
{
    protected IzinService $izinService;

    public function __construct(IzinService $izinService)
    {
        $this->izinService = $izinService;
    }

    /**
     * Halaman Pengajuan Izin / Sakit oleh Wali Murid
     */
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();

        $riwayatIzin = Presensi::where('user_type', 'siswa')
            ->where('user_id', $siswa->id)
            ->whereIn('status', ['Izin', 'Sakit', 'Dispensasi'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('siswa-portal.izin.index', [
            'siswa'       => $siswa,
            'riwayatIzin' => $riwayatIzin,
            'lembaga'     => PengaturanLembaga::first(),
        ]);
    }

    /**
     * Simpan Pengajuan Izin / Sakit Baru
     */
    public function store(StoreSiswaIzinRequest $request)
    {
        $siswa = Auth::guard('siswa')->user();
        $validated = $request->validated();

        $mulai = Carbon::parse($validated['tanggal_mulai']);
        $selesai = Carbon::parse($validated['tanggal_selesai']);
        $validated['tanggal_mulai'] = $mulai->toDateString();
        $validated['tanggal_selesai'] = $selesai->toDateString();
        if ($mulai->diffInDays($selesai) > 30) {
            return back()->with('error', 'Rentang izin maksimal adalah 30 hari.');
        }

        $created = DB::transaction(function () use ($siswa, $validated, $request) {
            $siswa->newQuery()->lockForUpdate()->findOrFail($siswa->id);

            $records = Presensi::where('user_type', 'siswa')
                ->where('user_id', $siswa->id)
                ->whereBetween('tanggal', [$validated['tanggal_mulai'], $validated['tanggal_selesai']])
                ->lockForUpdate()
                ->get();

            foreach ($records as $record) {
                if ($record->jam_masuk || $record->jam_pulang
                    || !in_array($record->status, ['Izin', 'Sakit'], true)
                    || $record->status_approval !== 'rejected') {
                    throw ValidationException::withMessages([
                        'tanggal_mulai' => 'Rentang tanggal memuat presensi atau pengajuan yang sudah tercatat. Pilih tanggal lain.',
                    ]);
                }
            }

            return $this->izinService->recordIzinMultiDays(
                'siswa',
                $siswa->id,
                $validated['tanggal_mulai'],
                $validated['tanggal_selesai'],
                $validated['status'],
                $validated['keterangan'],
                $request->file('bukti')
            );
        });

        return redirect()->route('siswa.izin')->with('success', "Pengajuan {$validated['status']} untuk {$created} hari berhasil disimpan.");
    }
}
