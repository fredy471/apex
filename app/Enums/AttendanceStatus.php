<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case PRESENT = 'present';
    case ABSENT = 'absent';
    case RETARD = 'retard';

    public function label(): string
    {
        return match($this){
            self::PRESENT => 'Présent',
            self::ABSENT => 'Absent',
            self::RETARD => 'En retard',
        };
    }
}
