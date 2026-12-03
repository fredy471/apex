<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case ACTIVE = 'active';
    case DESACTIVEE = 'desactivee';
    case ANNULEE = 'annulee';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Activée',
            self::DESACTIVEE => 'Désactivée',
            self::ANNULEE => 'annulée',
        };
    }
}
