<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class MedicalTeam extends Authenticatable
{
    protected $fillable = [
        'name',
        'username',
        'password',
        'profile_image',
        'role',
        'bio',
        'total_duty_hours',
        'is_active',
    ];
}
