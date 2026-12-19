<?php

namespace App\Enums;

enum ConversationStatus: string
{
    case AI_ACTIVE = 'AI_ACTIVE';
    case WAITING_FOR_STAFF = 'WAITING_FOR_STAFF';
    case STAFF_ACTIVE = 'STAFF_ACTIVE';
    case CLOSED = 'CLOSED';

    public function label(): string
    {
        return match ($this) {
            self::AI_ACTIVE => 'AI Active',
            self::WAITING_FOR_STAFF => 'Waiting for Staff',
            self::STAFF_ACTIVE => 'Staff Active',
            self::CLOSED => 'Closed',
        };
    }
}
