<?php

namespace App\Services\Keuangan;

use App\Models\KeuanganPengeluaran;
use App\Models\SppPembayaran;
use Illuminate\Support\Facades\DB;

class SaldoInstansi
{
    public const SUMBER = ['tunai' => 'Kas Tunai', 'transfer' => 'Rekening Bank'];

    public function ringkasan(string $departemenId): array
    {
        $saldoAwal = DB::table('keuangan_saldo_awals')->where('departemen_id', $departemenId)->pluck('nominal', 'sumber');
        $masuk = SppPembayaran::where('departemen_id', $departemenId)->whereDate('tanggal_bayar', '<=', today()->toDateString())
            ->selectRaw('metode, SUM(total) AS jumlah')->groupBy('metode')->pluck('jumlah', 'metode');
        $keluar = KeuanganPengeluaran::where('departemen_id', $departemenId)->whereDate('tanggal', '<=', today()->toDateString())
            ->selectRaw('sumber, SUM(nominal) AS jumlah')->groupBy('sumber')->pluck('jumlah', 'sumber');

        $ringkasan = [];
        foreach (self::SUMBER as $sumber => $label) {
            $awal = (int) $saldoAwal->get($sumber, 0);
            $penerimaan = (int) $masuk->get($sumber, 0);
            $pengeluaran = (int) $keluar->get($sumber, 0);
            $ringkasan[$sumber] = [
                'label' => $label, 'awal' => $awal, 'ditetapkan' => $saldoAwal->has($sumber),
                'masuk' => $penerimaan, 'keluar' => $pengeluaran, 'saldo' => $awal + $penerimaan - $pengeluaran,
            ];
        }

        return $ringkasan;
    }
}
