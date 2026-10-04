<?php

namespace App\Enums;

enum RegistrationRequestStatus: string
{
    case EN_ATTENTE='en_attente';
    case TRAITEE='traitee';
    case REJETEE='rejetee';

    public function labels(): string
    {
        return match($this) {
            self::EN_ATTENTE=> 'En attente',
            self::TRAITEE=> 'Traitée',
            self::REJETEE=> 'Rejetée',
        };
    }
}
