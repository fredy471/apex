<?php

namespace App\Enums;

enum ConductLevel: string
{
    case GREEN = 'green';
    case YELLOW = 'yellow';
    case RED = 'red';

    // Bornes hautes EXCLUES : green = [0 ; 30[, yellow = [30 ; 50[, red = [50 ; +∞[
    public const GREEN_BELOW_PERCENT = 30;
    public const YELLOW_BELOW_PERCENT = 50;

    public static function fromCounts(int $late, int $held): self
    {
        // Comparaison en entiers (late/held < 30 %  <=>  late*100 < 30*held) :
        // pas d'erreur d'arrondi flottant sur les valeurs limites
        return match (true) {
            $late * 100 < self::GREEN_BELOW_PERCENT * $held => self::GREEN,
            $late * 100 < self::YELLOW_BELOW_PERCENT * $held => self::YELLOW,
            default => self::RED,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::GREEN => 'Bonne',
            self::YELLOW => 'À améliorer',
            self::RED => 'Préoccupante',
        };
    }
}
