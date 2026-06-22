<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['certification_id', 'domain_id', 'question', 'correct_answer', 'explanation'];

    public function certification()
    {
        return $this->belongsTo(Certification::class);
    }

    public function domain()
    {
        return $this->belongsTo(Domain::class);
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class);
    }
}
