<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCertification extends Model
{
    protected $fillable = ['user_id', 'certification_id', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
