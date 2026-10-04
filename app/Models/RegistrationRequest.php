<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationRequest extends Model
{
    use HasFactory;
    protected $fillable = ['training_session_id', 'first_name', 'last_name', 'email', 'phone', 'address', 'status', 'converted_student_id'];

    public function trainingSession()
    {
        return $this->belongsTo(trainingSession::class);
    }

    public function convertedStudent()
    {
        return $this->belongsTo(Student::class, 'converted_student_id');
    }

}
