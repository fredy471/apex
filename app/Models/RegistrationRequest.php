<?php

namespace App\Models;

use App\Enums\RegistrationRequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class RegistrationRequest extends Model
{
    use HasFactory;
    protected $fillable = ['training_session_id', 'user_id', 'first_name', 'last_name', 'email', 'phone', 'address', 'status', 'rejection_reason', 'processed_at', 'date_of_birth', 'converted_student_id'];

    #[Override]
    protected function casts()
    {
        return [
            'date_of_birth' => 'date:Y-m-d',
            'status' => RegistrationRequestStatus::class,
            'processed_at' => 'datetime',
        ];
    }
    public function trainingSession()
    {
        return $this->belongsTo(TrainingSession::class);
    }

    public function convertedStudent()
    {
        return $this->belongsTo(Student::class, 'converted_student_id');
    }

    public function scopeOwnedBy($query, \App\Models\User $user)
    {
        return $query->where(fn($q) => $q
            ->where('user_id', $user->id)
            ->orWhere('email', $user->email));
    }
}
