<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\EnrollmentStatus;
use App\Enums\PaymentStatus;

class Enrollment extends Model
{
    protected $fillable = ['student_id', 'training_session_id', 'enrolled_at', 'status', 'cancelled_at', 'amount', 'cancellation_reason'];

    protected function casts(): array
    {
        return [
            'enrolled_at' => 'datetime',
            'status' => EnrollmentStatus::class,
            'cancelled_at' => 'datetime',
            'amount' => 'decimal:2',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function trainingSession()
    {
        return $this->belongsTo(TrainingSession::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeActive($query)
    {
        return $query->where($query->getModel()->qualifyColumn('status'), 'active');
    }
}
