<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TrainingSessionsStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Training;
use App\Models\Trainer;
use App\Models\Enrollment;
use Illuminate\Database\Eloquent\SoftDeletes;


class TrainingSession extends Model
{
    use HasFactory, SoftDeletes;

    protected  $fillable = ['training_id', 'trainer_id', 'start_date', 'end_date', 'max_participants', 'status', 'deleted_at'];

    protected function casts(): array
    {
        return [
            'status' => TrainingSessionsStatus::class,
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
            ->withPivot(['id', 'status', 'enrolled_at'])
            ->withTimestamps();
    }

    public function registrationRequests()
    {
        return $this->hasMany(RegistrationRequest::class);
    }

    public function attendanceSessions()
    {
        return $this->hasMany(AttendanceSession::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function scopeAvailable($query)
    {
        return $query
            ->where('status', TrainingSessionsStatus::OUVERTE)
            ->where(function ($query) {
                $query->whereNull('max_participants')
                    ->orWhereRaw('max_participants > (SELECT COUNT(*) FROM enrollments WHERE enrollments.training_session_id = training_sessions.id)');
            })
            ->where('start_date', '>', now());
    }

    public function scopeUpcoming($query)
    {
        return $query
            ->whereIn('status', [
                TrainingSessionsStatus::PLANIFIE,
                TrainingSessionsStatus::OUVERTE,
            ])
            ->where('start_date', '>', now())
            ->orderBy('start_date');
    }
}
