<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case PENDING = 'PENDING';
    case CONFIRMED = 'CONFIRMED';
    case EXPIRED = 'EXPIRED';
    case CANCELLED = 'CANCELLED';
    case CONVERTED_TO_ORDER = 'CONVERTED_TO_ORDER';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::CONFIRMED => 'Confirmed',
            self::EXPIRED => 'Expired',
            self::CANCELLED => 'Cancelled',
            self::CONVERTED_TO_ORDER => 'Converted to Order',
        };
    }
}
