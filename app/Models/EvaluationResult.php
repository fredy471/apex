<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationResult extends Model
{
    protected $fillable = ['evaluation_id', 'student_id', 'note'];

    public function evaluation()
    {
        return $this->belongsTo(evaluation::class);
    }

    public function student()
    {
        return $this->belongsTo(student::class);
    }
}
