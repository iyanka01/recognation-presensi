<?php

namespace App\Services\Presensi;

use App\Models\Departemen;
use App\Models\PengaturanLembaga;

class GpsValidationService
{
    /**
     * Hitung jarak dalam meter menggunakan rumus Haversine.
     */
    public function calculateDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // meter

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)
        ));

        return $angle * $earthRadius;
    }

    /**
     * Validasi koordinat GPS pengguna terhadap radius departemen/cabang (prioritas) atau lembaga pusat.
     *
     * @return array{valid: bool, distance: int|null, message: string|null}
     */
    public function validateRadius(?float $latitude, ?float $longitude, ?Departemen $departemen = null): array
    {
        $targetLat = null;
        $targetLng = null;
        $radiusMax = 100;

        if ($departemen && $departemen->hasCustomLocation()) {
            $targetLat = (float) $departemen->latitude;
            $targetLng = (float) $departemen->longitude;
            $radiusMax = (int) ($departemen->radius_meter ?? 100);
        } else {
            $lembaga = PengaturanLembaga::first();
            if ($lembaga && $lembaga->latitude && $lembaga->longitude) {
                $targetLat = (float) $lembaga->latitude;
                $targetLng = (float) $lembaga->longitude;
                $radiusMax = (int) ($lembaga->radius_meter ?? 100);
            }
        }

        if ($targetLat === null || $targetLng === null) {
            return ['valid' => true, 'distance' => null, 'message' => null];
        }

        if ($latitude === null || $longitude === null) {
            return [
                'valid' => false,
                'distance' => null,
                'message' => 'Lokasi GPS wajib diaktifkan untuk melakukan presensi.',
            ];
        }

        $distance = (int) round($this->calculateDistance(
            $targetLat,
            $targetLng,
            $latitude,
            $longitude
        ));

        if ($distance > $radiusMax) {
            return [
                'valid' => false,
                'distance' => $distance,
                'message' => "Anda berada di luar jangkauan radius sekolah ({$distance}m dari batas maksimal {$radiusMax}m).",
            ];
        }

        return ['valid' => true, 'distance' => $distance, 'message' => null];
    }
}
