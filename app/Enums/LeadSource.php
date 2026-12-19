<?php

namespace App\Enums;

enum LeadSource: string
{
    case WEBSITE = 'WEBSITE';
    case AI_CHAT = 'AI_CHAT';
    case PHONE = 'PHONE';
    case WALK_IN = 'WALK_IN';
    case SOCIAL_MEDIA = 'SOCIAL_MEDIA';
    case OTHER = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::WEBSITE => 'Website',
            self::AI_CHAT => 'AI Chat',
            self::PHONE => 'Phone',
            self::WALK_IN => 'Walk-in',
            self::SOCIAL_MEDIA => 'Social Media',
            self::OTHER => 'Other',
        };
    }
}
