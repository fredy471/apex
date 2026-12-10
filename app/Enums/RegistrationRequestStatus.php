<?php

namespace App\Enums;

enum RegistrationRequestStatus: string
{
    case EN_ATTENTE='en_attente';
    case TRAITEE='traitee';
    case REJETEE='rejetee';
    case ANNULEE='annulee';

    public function label(): string
    {
        return match($this) {
            self::EN_ATTENTE=> 'En attente',
            self::TRAITEE=> 'Traitée',
            self::REJETEE=> 'Rejetée',
            self::ANNULEE=> 'Annulée',
        };
    }
}
