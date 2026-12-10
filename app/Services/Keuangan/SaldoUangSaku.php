<?php

namespace App\Services\Keuangan;

use App\Models\BendaharaAccount;
use App\Models\UangSakuMutasi;
use App\Models\UangSakuRekening;
use Illuminate\Validation\ValidationException;

class SaldoUangSaku
{
    public function rekening(string $siswaId, string $departemenId): UangSakuRekening
    {
        $rekening = UangSakuRekening::firstOrCreate(['siswa_id' => $siswaId, 'departemen_id' => $departemenId], ['saldo' => 0]);

        return UangSakuRekening::lockForUpdate()->findOrFail($rekening->id);
    }

    public function catat(UangSakuRekening $rekening, BendaharaAccount $akun, array $data): UangSakuMutasi
    {
        $tercatat = $rekening->mutasi()->where('request_id', $data['request_id'])->first();
        if ($tercatat) {
            return $tercatat;
        }

        $saldo = $rekening->saldo + ($data['jenis'] === 'masuk' ? $data['nominal'] : -$data['nominal']);
        if ($saldo < 0) {
            throw ValidationException::withMessages(['nominal' => 'Saldo uang saku belum mencukupi.']);
        }

        $mutasi = $rekening->mutasi()->create([
            'bendahara_account_id' => $akun->id,
            'request_id' => $data['request_id'],
            'jenis' => $data['jenis'],
            'nominal' => $data['nominal'],
            'keterangan' => $data['keterangan'],
            'saldo_setelah' => $saldo,
        ]);
        $rekening->update(['saldo' => $saldo]);

        return $mutasi;
    }
}
