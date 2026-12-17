<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Trainer;
use App\Models\Student;
use App\Models\Payment;

#[Fillable(['first_name', 'last_name', 'phone', 'address', 'email', 'date_of_birth', 'password', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function trainer()
    {
        return $this->hasOne(Trainer::class);
    }

    public function createdStudents()
    {
        return $this->hasMany(Student::class, 'created_by');
    }

    public function createdTrainers()
    {
        return $this->hasMany(Trainer::class, 'created_by');
    }

    public function createdTrainings()
    {
        return $this->hasMany(Training::class, 'created_by');
    }

    public function recordedPayments()
    {
        return $this->hasMany(Payment::class, 'created_by');
    }
}
