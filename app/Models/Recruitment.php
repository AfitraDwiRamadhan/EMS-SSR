<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recruitment extends Model
{
    protected $fillable = [
        'full_name',
        'age',
        'discord',
        'roblox_username',
        'ktp_image',
        'vision_mission',
        'roleplay_experience',
        'reason',
        'status',
    ];
}
