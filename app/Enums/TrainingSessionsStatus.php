<?php

namespace App\Enums;

enum TrainingSessionsStatus: string
{
    case PLANIFIE='planifie';
    case OUVERTE='ouverte';
    case EN_COURS='en_cours';
    case TERMINEE='terminee';

    public function label(): string
    {
        return match($this) {
            self::PLANIFIE => 'planifiée',
             self::OUVERTE=> 'ouverte',
            self::EN_COURS=> 'en cours',
            self::TERMINEE=> 'terminée',
        };
    }
}
