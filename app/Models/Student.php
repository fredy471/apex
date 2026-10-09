<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;
use Illuminate\Database\Eloquent\SoftDeletes;


class Student extends Model

{
    use SoftDeletes, HasFactory;

    protected $fillable = ['user_id', 'created_by', 'deleted_at'];

    #[Override]
    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function session()
    {
        return $this->belongsToMany(TrainingSession::class, 'enrollments')
            ->withPivot(['id', 'status', 'enrolled_at'])
            ->withTimestamps();
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function evaluationResults()
    {
        return $this->hasMany(EvaluationResult::class);
    }


    public function registrationRequest()
    {
        return $this->hasOne(RegistrationRequest::class, 'converted_student_id');
    }

    public function payments()
    {
        return $this->hasManyThrough(Payment::class, Enrollment::class);
    }
}
