<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    protected $fillable = ['training_session_id', 'date', 'start_time', 'end_time'];

    protected function casts(): array 
    {
        return [
            'date' =>'date',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    public function trainingSession()
    {
        return $this->belongsTo(TrainingSession::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
