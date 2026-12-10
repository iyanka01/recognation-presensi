<?php

namespace App\Services\Keuangan;

use App\Models\Siswa;
use App\Models\SppKeringanan;
use App\Models\SppPembayaran;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\DB;

class PesanKeuangan
{
    public const FORMAT = [
        'pembayaran' => 'Pembayaran {nama_siswa} sebesar {nominal} sudah tercatat. Kuitansi {kuitansi} tersedia di menu Keuangan.',
        'beasiswa' => 'Keringanan SPP {nama_siswa} untuk {periode} telah ditetapkan: {nominal}.',
    ];

    public function formatUntuk(string $departemenId): array
    {
        return DB::table('keuangan_format_pesans')->where('departemen_id', $departemenId)
            ->pluck('pesan', 'jenis')->all() + self::FORMAT;
    }

    public function pembayaran(SppPembayaran $item): bool
    {
        $tagihan = $item->tagihans()->firstOrFail();
        return $this->kirim($item->departemen_id, 'pembayaran', Siswa::find($tagihan->siswa_id), [
            '{nominal}' => 'Rp'.number_format($item->total, 0, ',', '.'),
            '{kuitansi}' => ($tagihan->jenis_iuran_id ? 'IUR-' : 'SPP-').str_pad($item->id, 6, '0', STR_PAD_LEFT),
        ]);
    }

    public function beasiswa(SppKeringanan $item): bool
    {
        return $this->kirim($item->departemen_id, 'beasiswa', $item->siswa, [
            '{nominal}' => $item->bebas ? 'pembebasan penuh' : 'potongan hingga Rp'.number_format($item->potongan, 0, ',', '.'),
            '{periode}' => $item->periode->locale('id')->isoFormat('MMMM YYYY'),
        ]);
    }

    private function kirim(string $departemenId, string $jenis, ?Siswa $siswa, array $nilai): bool
    {
        if (!$siswa?->no_hp_wali) {
            return false;
        }

        $pesan = strtr($this->formatUntuk($departemenId)[$jenis], ['{nama_siswa}' => $siswa->nama_lengkap] + $nilai);
        return (bool) (app(WhatsAppService::class)->sendMessage($siswa->no_hp_wali, $pesan)['success'] ?? false);
    }
}
