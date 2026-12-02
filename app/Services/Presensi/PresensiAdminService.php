<?php

namespace App\Services\Presensi;

use App\Models\Guru;
use App\Models\Presensi;
use App\Models\Siswa;
use App\Services\Security\DepartemenScopeService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class PresensiAdminService
{
    public function query(?string $departemenId): Builder
    {
        return Presensi::query()->when($departemenId && $departemenId !== 'all', function ($query) use ($departemenId) {
            $query->where(function ($presensi) use ($departemenId) {
                $presensi->where(fn ($row) => $row->where('user_type', 'siswa')
                    ->whereIn('user_id', $this->siswa($departemenId)->select('id')))
                    ->orWhere(fn ($row) => $row->where('user_type', 'guru')
                        ->whereIn('user_id', $this->guru($departemenId)->select('guru.id')));
            });
        });
    }

    public function resolveUserByQr(string $qr, ?string $departemenId): Siswa|Guru|null
    {
        $siswa = $this->siswa($departemenId);
        $guru = $this->guru($departemenId);

        return (clone $siswa)->find($qr)
            ?? (clone $guru)->find($qr)
            ?? $siswa->where('nis', $qr)->first()
            ?? $guru->where('nip', $qr)->first();
    }

    public function reset(array $ids, ?string $departemenId): int
    {
        $ids = array_values(array_unique($ids));

        return DB::transaction(function () use ($ids, $departemenId) {
            $query = $this->query($departemenId)->whereKey($ids);
            $deleted = $query->delete();
            abort_unless($deleted === count($ids), 403);

            return $deleted;
        });
    }

    public function siswa(?string $departemenId): Builder
    {
        return Siswa::query()->when($departemenId, fn ($query) => $query
            ->whereHas('kelas', fn ($kelas) => $kelas->where('departemen_id', $departemenId)));
    }

    public function guru(?string $departemenId): Builder
    {
        return DepartemenScopeService::applyGuruDepartemenFilter(Guru::query(), $departemenId);
    }
}
