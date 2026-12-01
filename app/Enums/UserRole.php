<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Admin = 'admin';
    case Coordinator = 'coordinator';
    case Viewer = 'viewer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super admin',
            self::Admin => 'Admin',
            self::Coordinator => 'Coordinator',
            self::Viewer => 'Viewer',
        };
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this, [self::SuperAdmin, self::Admin, self::Coordinator], true);
    }
}
