<?php

namespace App\Services\Presensi;

use App\Models\Guru;
use App\Models\HariLibur;
use App\Models\PengaturanJam;
use App\Models\Presensi;
use App\Models\Siswa;

class PresensiScheduleService
{
    /**
     * Cek apakah tanggal tertentu adalah hari libur.
     */
    public static function departemenPresensi(Siswa|Guru $user, ?Presensi $presensi = null): ?string
    {
        return $presensi?->departemen_absen_id
            ?? ($user instanceof Guru ? $user->departemen_id : $user->kelas?->departemen_id);
    }

    public function cekHariLibur(string $tanggal, ?string $departemenId = null): ?HariLibur
    {
        return HariLibur::isHoliday($tanggal, $departemenId);
    }

    /**
     * Ambil pengaturan jam presensi berdasarkan hierarki:
     * Siswa: Kelas -> Departemen
     * Guru: Departemen -> Guru Umum
     */
    public function getPengaturanJam(Siswa|Guru $user, string $userType, string $hari, ?Presensi $presensi = null): ?PengaturanJam
    {
        if ($userType === 'siswa') {
            $kelas = $user->kelas;
            $departemenId = $kelas?->departemen_id;

            $pengaturan = PengaturanJam::where('tipe', 'kelas')
                ->where('kelas_id', $user->kelas_id)
                ->where('hari', $hari)
                ->first();

            if (!$pengaturan && $departemenId) {
                $pengaturan = PengaturanJam::where('tipe', 'departemen')
                    ->where('departemen_id', $departemenId)
                    ->where('hari', $hari)
                    ->first();
            }

            return $pengaturan ?? PengaturanJam::where('tipe', 'guru')->where('hari', $hari)->first();
        }

        $departemenId = self::departemenPresensi($user, $presensi);
        $pengaturan = null;

        if ($departemenId) {
            $pengaturan = PengaturanJam::where('tipe', 'departemen')
                ->where('departemen_id', $departemenId)
                ->where('hari', $hari)
                ->first();
        }

        if (!$pengaturan) {
            $pengaturan = PengaturanJam::where('tipe', 'guru')
                ->where('hari', $hari)
                ->first() ?: PengaturanJam::where('tipe', 'guru')->first();
        }

        return $pengaturan;
    }
}
