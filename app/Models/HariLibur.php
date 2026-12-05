<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HariLibur extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }

    public function scopeUntukDepartemen(Builder $query, ?string $departemenId): Builder
    {
        return $query->where(function (Builder $scope) use ($departemenId) {
            $scope->whereNull('departemen_id');
            if ($departemenId !== null) {
                $scope->orWhere('departemen_id', $departemenId);
            }
        });
    }

    /**
     * Cek apakah suatu tanggal (Y-m-d) merupakan hari libur (baik tipe tanggal maupun hari rutin).
     */
    public static function isHoliday(string $tanggal, ?string $departemenId = null): ?self
    {
        $hariIndo = \Carbon\Carbon::parse($tanggal)->locale('id')->dayName;

        return self::untukDepartemen($departemenId)->where(function ($query) use ($tanggal, $hariIndo) {
            $query->where(fn ($date) => $date->where('tipe', 'tanggal')->where('tanggal', $tanggal))
                ->orWhere(fn ($day) => $day->where('tipe', 'hari')->where('hari', $hariIndo));
        })->orderByRaw("CASE WHEN tipe = 'tanggal' THEN 0 ELSE 1 END")
            ->orderByRaw('CASE WHEN departemen_id IS NULL THEN 1 ELSE 0 END')->first();
    }

    /**
     * Ambil seluruh tanggal libur (Y-m-d) dalam rentang tanggal tertentu (tipe tanggal + hari rutin).
     */
    public static function getHolidayDatesInRange(\Carbon\Carbon $start, \Carbon\Carbon $end, ?string $departemenId = null): array
    {
        return array_keys(self::getHolidayMapInRange($start, $end, $departemenId));
    }

    /**
     * Ambil map tanggal libur ['Y-m-d' => 'keterangan'] dalam rentang tanggal tertentu (tipe tanggal + hari rutin).
     */
    public static function getHolidayMapInRange(\Carbon\Carbon $start, \Carbon\Carbon $end, ?string $departemenId = null): array
    {
        $query = self::untukDepartemen($departemenId)->orderByRaw('CASE WHEN departemen_id IS NULL THEN 0 ELSE 1 END');
        $map = (clone $query)->where('tipe', 'tanggal')
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->pluck('keterangan', 'tanggal')
            ->toArray();

        $hariRutins = $query->where('tipe', 'hari')
            ->whereNotNull('hari')
            ->pluck('keterangan', 'hari')
            ->toArray();

        if (!empty($hariRutins)) {
            $cur = $start->copy();
            while ($cur->lte($end)) {
                $tglStr = $cur->toDateString();
                $hariIndo = $cur->locale('id')->dayName;
                if (isset($hariRutins[$hariIndo]) && !isset($map[$tglStr])) {
                    $map[$tglStr] = $hariRutins[$hariIndo];
                }
                $cur->addDay();
            }
        }

        return $map;
    }
}
