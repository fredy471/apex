<?php

namespace App\Models;

use App\Enums\TrainingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Training extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'description', 'image', 'price', 'status', 'created_by'];

    protected function casts(): array
    {
        return [
            'status' => TrainingStatus::class,
            'price' => 'decimal:2',
            'deleted_at' => 'datetime',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'images/formations/')) {
            return is_file(public_path($this->image))
                ? asset($this->image)
                : null;
        }

        if (! Storage::disk('public')->exists($this->image)) {
            return null;
        }

        return Storage::disk('public')->url($this->image);
    }

    protected static function booted(): void
    {
        static::deleted(function (Training $training) {
            if ($training->image) {
                Storage::disk(config('filesystems.default'))->delete($training->image);
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function trainingSessions()
    {
        return $this->hasMany(TrainingSession::class);
    }

    public function objectives()
    {
        return $this->hasMany(Objective::class)->orderBy('order');
    }

    public function enrollments()
    {
        return $this->hasManyThrough(Enrollment::class, TrainingSession::class);
    }
}
