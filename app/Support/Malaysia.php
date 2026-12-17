<?php

namespace App\Support;

final class Malaysia
{
    public const EAST = ['Sabah', 'Sarawak', 'W.P. Labuan'];

    public const STATES = [
        'Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Perak', 'Perlis',
        'Pulau Pinang', 'Sabah', 'Sarawak', 'Selangor', 'Terengganu',
        'W.P. Kuala Lumpur', 'W.P. Labuan', 'W.P. Putrajaya',
    ];

    public static function isEast(?string $state): bool
    {
        return in_array($state, self::EAST, true);
    }
}
