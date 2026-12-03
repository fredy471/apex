<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case ESPECES= 'especes';
    case MOBILE_MONEY= 'mobile_money';
    case VIREMENT= 'virement';

   public function label(): string
{
    return match ($this) {
        self::ESPECES => 'Espèces',
        self::MOBILE_MONEY => 'Mobile Money',
        self::VIREMENT => 'Virement',
    };
}

}
