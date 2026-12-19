<?php

namespace App\Enums;

enum SupportStatus: string
{
    case ONLINE = 'ONLINE';
    case BUSY = 'BUSY';
    case OFFLINE = 'OFFLINE';

    public function label(): string
    {
        return match ($this) {
            self::ONLINE => 'Online',
            self::BUSY => 'Busy',
            self::OFFLINE => 'Offline',
        };
    }
}
