<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class HariLibur extends Model
{
    use HasFactory, HasUuids;

    protected $guarded = [];

    /**
     * Cek apakah suatu tanggal (Y-m-d) merupakan hari libur (baik tipe tanggal maupun hari rutin).
     */
    public static function isHoliday(string $tanggal): ?self
    {
        $hariIndo = \Carbon\Carbon::parse($tanggal)->locale('id')->dayName;

        return self::where(function ($q) use ($tanggal) {
            $q->where('tipe', 'tanggal')->where('tanggal', $tanggal);
        })->orWhere(function ($q) use ($hariIndo) {
            $q->where('tipe', 'hari')->where('hari', $hariIndo);
        })->first();
    }

    /**
     * Ambil seluruh tanggal libur (Y-m-d) dalam rentang tanggal tertentu (tipe tanggal + hari rutin).
     */
    public static function getHolidayDatesInRange(\Carbon\Carbon $start, \Carbon\Carbon $end): array
    {
        $tanggalLiburs = self::where('tipe', 'tanggal')
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->pluck('tanggal')
            ->toArray();

        $hariRutins = self::where('tipe', 'hari')
            ->whereNotNull('hari')
            ->pluck('hari')
            ->toArray();

        if (empty($hariRutins)) {
            return $tanggalLiburs;
        }

        $holidays = $tanggalLiburs;
        $cur = $start->copy();
        while ($cur->lte($end)) {
            $hariIndo = $cur->locale('id')->dayName;
            if (in_array($hariIndo, $hariRutins)) {
                $holidays[] = $cur->toDateString();
            }
            $cur->addDay();
        }

        return array_values(array_unique($holidays));
    }

    /**
     * Ambil map tanggal libur ['Y-m-d' => 'keterangan'] dalam rentang tanggal tertentu (tipe tanggal + hari rutin).
     */
    public static function getHolidayMapInRange(\Carbon\Carbon $start, \Carbon\Carbon $end): array
    {
        $map = self::where('tipe', 'tanggal')
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->pluck('keterangan', 'tanggal')
            ->toArray();

        $hariRutins = self::where('tipe', 'hari')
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
