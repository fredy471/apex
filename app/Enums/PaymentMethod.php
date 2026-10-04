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
            self::ESPECES =>'Èspèces',
            self::MOBILE_MONEY =>'Mobile_money',
            self::VIREMENT =>'virement'
        };
    }

}
