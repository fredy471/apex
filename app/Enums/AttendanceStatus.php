<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case PRESENT = 'present';
    case ABSENT = 'absent';
    case RETARD = 'retard';

    public function labels(): string
    {
        return match($this){
            'PRESENT' => 'Présent',
            'ABSENT' => 'Absent',
            'RETARD'=> 'En retard',
        };
    }
}
