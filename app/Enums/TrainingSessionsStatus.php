<?php

namespace App\Enums;

enum TrainingSessionsStatus: string
{
    case A_VENIR = 'a_venir';
    case EN_COURS = 'en_cours';
    case TERMINEE = 'terminee';
    case ANNULEE = 'annulee';

    public function label(): string
    {
        return match ($this) {
            self::A_VENIR => 'à venir',
            self::EN_COURS => 'en cours',
            self::TERMINEE => 'terminée',
            self::ANNULEE => 'annulée', 
        };
    }
}
