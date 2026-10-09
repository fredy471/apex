<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\TrainingSession;
use App\Models\Enrollment;
use App\Models\User;


class Trainer extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = ['user_id', 'created_by', 'speciality', 'deleted_at'];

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

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function sessions()
    {
        return $this->hasMany(TrainingSession::class);
    }

    public function enrollments()
    {
        return $this->hasManyThrough(Enrollment::class, TrainingSession::class, 'trainer_id', 'training_session_id');
    }
}
