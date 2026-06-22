<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $fillable = ['name', 'description'];

    public function domains()
    {
        return $this->hasMany(Domain::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_certifications')
            ->withPivot('is_active')
            ->withTimestamps();
    }
}
