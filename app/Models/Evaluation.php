<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = ['training_session_id', 'title', 'description', 'evaluation_date'];

    protected function casts(): array
    {
        return [
            'evaluation_date' => 'date',
        ];
    }

    public function evaluationResults()
    {
        return $this->hasMany(EvaluationResult::class);
    }

    public function trainingSession()
    {
        return $this->belongsTo(TrainingSession::class);
    }
}
