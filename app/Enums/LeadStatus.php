<?php

namespace App\Enums;

enum LeadStatus: string
{
    case NEW = 'NEW';
    case CONTACTED = 'CONTACTED';
    case QUALIFIED = 'QUALIFIED';
    case NEGOTIATING = 'NEGOTIATING';
    case CONVERTED = 'CONVERTED';
    case LOST = 'LOST';

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'New',
            self::CONTACTED => 'Contacted',
            self::QUALIFIED => 'Qualified',
            self::NEGOTIATING => 'Negotiating',
            self::CONVERTED => 'Converted',
            self::LOST => 'Lost',
        };
    }
}
