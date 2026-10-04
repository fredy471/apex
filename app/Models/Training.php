<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TrainingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\TrainingSession;
use App\Models\User;

class Training extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'image', 'price', 'status', 'created_by'];

    protected function casts(): array
    {
        return [
            'status' => TrainingStatus::class,
            'price' => 'decimal:2',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function trainingSessions()
    {
        return $this->hasMany(TrainingSession::class);
    }
}
