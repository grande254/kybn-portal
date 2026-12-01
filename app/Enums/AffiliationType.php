<?php

declare(strict_types=1);

namespace App\Enums;

enum AffiliationType: string
{
    case School = 'school';
    case University = 'university';
    case Ngo = 'ngo';
    case Cbo = 'cbo';
    case None = 'none';

    public function label(): string
    {
        return match ($this) {
            self::School => 'School',
            self::University => 'University',
            self::Ngo => 'NGO',
            self::Cbo => 'Community organization',
            self::None => 'None',
        };
    }
}
