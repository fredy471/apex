<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TrainingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\TrainingSession;
use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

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

        return Storage::disk(config('filesystems.default'))->url($this->image);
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
        return $this->hasManyThrough( Enrollment::class, TrainingSession::class);
    }
}
