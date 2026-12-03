<?php

namespace App\Enums;

enum CourseResult: string
{
    case A_VENIR = 'a_venir';
    case EN_COURS = 'en_cours';
    case EN_ATTENTE = 'en_attente';
    case ADMIS = 'admis';
    case NON_ADMIS = 'non_admis';

    public function label(): string
    {
        return match ($this) {
            self::A_VENIR => 'Session à venir',
            self::EN_COURS => 'Session en cours',
            self::EN_ATTENTE => 'Résultat en attente',
            self::ADMIS => 'Admis',
            self::NON_ADMIS => 'Non admis',
        };
    }
}
