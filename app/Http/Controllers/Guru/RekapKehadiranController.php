<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Services\Laporan\LaporanService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapKehadiranController extends Controller
{
    public function index(Request $request, LaporanService $laporan)
    {
        $today = Carbon::today();
        $filters = $request->validate([
            'periode' => 'nullable|in:mingguan,bulanan,tahunan',
            'tanggal' => 'nullable|date_format:Y-m-d|before_or_equal:'.$today->toDateString(),
        ]);
        $periode = $filters['periode'] ?? 'bulanan';
        $tanggal = Carbon::parse($filters['tanggal'] ?? $today->toDateString());

        [$mulai, $akhir] = match ($periode) {
            'mingguan' => [$tanggal->copy()->startOfWeek(Carbon::MONDAY), $tanggal->copy()->endOfWeek(Carbon::SUNDAY)],
            'tahunan' => [$tanggal->copy()->startOfYear(), $tanggal->copy()->endOfYear()],
            default => [$tanggal->copy()->startOfMonth(), $tanggal->copy()->endOfMonth()],
        };

        $data = $laporan->getRekapIndividu($request->user('guru'), [
            'dari' => $mulai->toDateString(),
            'sampai' => $akhir->min($today)->toDateString(),
        ]);

        $sebelumnya = $mulai->copy()->subDay()->toDateString();
        $berikutnya = $akhir->lt($today) ? $akhir->copy()->addDay()->toDateString() : null;

        return view('guru.rekap.index', $data + compact('periode', 'tanggal', 'today', 'sebelumnya', 'berikutnya'));
    }
}
