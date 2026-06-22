<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    protected $fillable = ['certification_id', 'name'];

    public function certification()
    {
        return $this->belongsTo(Certification::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
