<?php

namespace App\Enums;

enum TransmissionType: string
{
    case AUTOMATIC = 'AUTOMATIC';
    case MANUAL = 'MANUAL';
    case CVT = 'CVT';
    case DCT = 'DCT';

    public function label(): string
    {
        return match ($this) {
            self::AUTOMATIC => 'Automatic',
            self::MANUAL => 'Manual',
            self::CVT => 'CVT',
            self::DCT => 'Dual-Clutch',
        };
    }
}
