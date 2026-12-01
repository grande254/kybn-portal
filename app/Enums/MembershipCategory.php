<?php

declare(strict_types=1);

namespace App\Enums;

use Carbon\Carbon;
use InvalidArgumentException;

enum MembershipCategory: string
{
    case Junior = 'junior';
    case Youth = 'youth';
    case Kaya = 'kaya';

    public function label(): string
    {
        return match ($this) {
            self::Junior => 'Junior',
            self::Youth => 'Youth',
            self::Kaya => 'Kaya',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Junior => 'warning',
            self::Youth => 'success',
            self::Kaya => 'info',
        };
    }

    public static function forDate(string|Carbon $date): self
    {
        $age = ($date instanceof Carbon ? $date->copy() : Carbon::parse($date))->age;

        return match (true) {
            $age < 12 => throw new InvalidArgumentException('Minimum age is 12.'),
            $age < 18 => self::Junior,
            $age <= 35 => self::Youth,
            default => self::Kaya,
        };
    }
}
