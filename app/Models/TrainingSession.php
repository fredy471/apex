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

    protected  $fillable = ['training_id', 'trainer_id', 'start_date', 'end_date', 'max_participants', 'status'];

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
            ->where('status', TrainingSessionsStatus::EN_COURS)
            ->where('end_date', '>=', now())
            ->where(function ($query) {
                $query->whereNull('max_participants')
                    ->orWhereRaw("
                    max_participants > (
                        SELECT COUNT(*)
                        FROM enrollments en
                        WHERE en.training_session_id = training_sessions.id
                        AND en.status = 'active'
                    )
                ");
            });
    }


    public function scopeUpcomingPublic($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($q) {
                $q->where('status', TrainingSessionsStatus::A_VENIR)
                    ->where('start_date', '>', now());
            })

                ->orWhere(function ($q) {
                    $q->where('status', TrainingSessionsStatus::EN_COURS)
                        ->where('end_date', '>=', now());
                });
        })
            ->orderBy('start_date');
    }
}
