<?php

declare(strict_types=1);

namespace App\Services\Location;

class LocationValidation
{
    public function calculateDistance(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {
        $earthRadius = 6371000;

        $lat1Rad = deg2rad($lat1);
        $lat2Rad = deg2rad($lat2);
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLon = deg2rad($lon2 - $lon1);

        $a = sin($deltaLat / 2) ** 2
            + cos($lat1Rad) * cos($lat2Rad) * sin($deltaLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    public function isWithinGeofence(
        float|string $salespersonLat,
        float|string $salespersonLon,
        float|string $customerLat,
        float|string $customerLon
    ): bool {
        $distance = $this->calculateDistance(
            (float) $salespersonLat, (float) $salespersonLon,
            (float) $customerLat, (float) $customerLon
        );

        return $distance <= config('location.allowed_radius_meters');
    }
}