<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Objective extends Model
{
    protected $fillable = ['title', 'order'];
    public function training()
    {
        return $this->belongsTo(Training::class);
    }
}
