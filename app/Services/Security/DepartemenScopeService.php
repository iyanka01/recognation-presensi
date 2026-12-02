<?php

namespace App\Services\Security;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class DepartemenScopeService
{
    /**
     * Mengembalikan ID departemen yang dikunci jika user yang login adalah Admin Departemen.
     * Mengembalikan null jika Admin Pusat (atau bukan guard web).
     */
    public static function currentDepartemenId(): ?string
    {
        $user = Auth::guard('web')->user();

        if ($user && method_exists($user, 'scopedDepartemenId')) {
            return $user->scopedDepartemenId();
        }

        return null;
    }

    /**
     * Jika Admin Departemen login, paksa menggunakan departemen_id miliknya (anti-IDOR).
     * Jika Admin Pusat, gunakan nilai filter yang dikirim dari request.
     */
    public static function resolveDepartemenId(?string $requestedDepartemenId = null): ?string
    {
        $scoped = self::currentDepartemenId();

        return $scoped ?: $requestedDepartemenId;
    }

    /**
     * Terapkan filter departemen pada query Guru (mendukung multi-departemen via pivot departemen_guru).
     */
    public static function applyGuruDepartemenFilter(Builder $query, ?string $departemenId): Builder
    {
        if (empty($departemenId) || $departemenId === 'all') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($departemenId) {
            $q->where('departemen_id', $departemenId)
                ->orWhereHas('departemens', function (Builder $d) use ($departemenId) {
                    $d->where('departemen.id', $departemenId);
                });
        });
    }
}
