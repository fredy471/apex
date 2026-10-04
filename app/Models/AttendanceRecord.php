<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\AttendanceStatus;

class AttendanceRecord extends Model
{
    protected $fillable = ['attendance_session_id', 'student_id', 'status'];

    protected function casts(): array
    {
        return [
            'status' =>  AttendanceStatus::class,
        ];
    }

    public function attendanceSession()
    {
        return $this->belongsTo(AttendanceSession::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
