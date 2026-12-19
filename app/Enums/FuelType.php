<?php

namespace App\Enums;

enum FuelType: string
{
    case GASOLINE = 'GASOLINE';
    case DIESEL = 'DIESEL';
    case ELECTRIC = 'ELECTRIC';
    case HYBRID = 'HYBRID';
    case PLUGIN_HYBRID = 'PLUGIN_HYBRID';

    public function label(): string
    {
        return match ($this) {
            self::GASOLINE => 'Gasoline',
            self::DIESEL => 'Diesel',
            self::ELECTRIC => 'Electric',
            self::HYBRID => 'Hybrid',
            self::PLUGIN_HYBRID => 'Plug-in Hybrid',
        };
    }
}
