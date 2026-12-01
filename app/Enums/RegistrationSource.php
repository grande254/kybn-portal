<?php

declare(strict_types=1);

namespace App\Enums;

enum RegistrationSource: string
{
    case PublicRegistration = 'public_registration';
    case GoogleFormImport = 'google_form_import';

    public function label(): string
    {
        return match ($this) {
            self::PublicRegistration => 'Public registration',
            self::GoogleFormImport => 'Google Form import',
        };
    }
}
