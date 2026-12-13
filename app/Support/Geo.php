<?php

namespace App\Support;

class Geo
{
    /**
     * Radius of the earth in meters.
     */
    private const EARTH_RADIUS_METERS = 6371000;

    /**
     * Calculate the great-circle distance between two coordinates in meters.
     */
    public static function distanceMeters(
        float $latitudeFrom,
        float $longitudeFrom,
        float $latitudeTo,
        float $longitudeTo
    ): float {
        $latFrom = deg2rad($latitudeFrom);
        $latTo = deg2rad($latitudeTo);
        $latDelta = $latTo - $latFrom;
        $lngDelta = deg2rad($longitudeTo - $longitudeFrom);

        $a = sin($latDelta / 2) ** 2
            + cos($latFrom) * cos($latTo) * sin($lngDelta / 2) ** 2;

        return 2 * self::EARTH_RADIUS_METERS * asin(min(1, sqrt($a)));
    }
}
