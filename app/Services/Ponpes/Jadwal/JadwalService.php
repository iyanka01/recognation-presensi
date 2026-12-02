<?php

namespace App\Services\Ponpes\Jadwal;

use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class JadwalService
{
    public const HARI = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    public function query(): Builder
    {
        return DB::table('ponpes_jadwal as jadwal')
            ->join('ponpes_kelas as kelas', 'kelas.id', '=', 'jadwal.kelas_id')
            ->join('ponpes_mapel as mapel', 'mapel.id', '=', 'jadwal.mapel_id')
            ->join('ponpes_pengajar as pengajar', 'pengajar.id', '=', 'jadwal.pengajar_id')
            ->leftJoin('guru', 'guru.id', '=', 'pengajar.guru_id')
            ->select('jadwal.*', 'kelas.nama as kelas', 'mapel.nama as mapel')
            ->selectRaw('COALESCE(guru.nama_lengkap, pengajar.nama) as guru');
    }

    public function aktifPada(Builder $query, CarbonInterface $tanggal): Builder
    {
        $date = $tanggal->toDateString();

        return $query->where('hari', $tanggal->dayOfWeekIso)->where('berlaku_mulai', '<=', $date)
            ->where(fn ($q) => $q->whereNull('berlaku_sampai')->orWhere('berlaku_sampai', '>=', $date));
    }

    public function libur(CarbonInterface $tanggal): bool
    {
        return DB::table('ponpes_hari_libur')->where('tanggal', $tanggal->toDateString())
            ->orWhere('hari', $tanggal->dayOfWeekIso)->exists();
    }
}
