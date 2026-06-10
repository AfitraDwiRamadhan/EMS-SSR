<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EMSRegistration extends Model
{
    protected $table = 'ems_registrations';

    protected $fillable = [

        'full_name',
        'age',
        'discord',
        'roblox_username',
        'ktp_image',
        'vision_mission',
        'roleplay_experience',
        'join_reason',
        'status',
        'batch_id'

    ];

    public function batch()
    {
        return $this->belongsTo(EmsRegistrationBatch::class, 'batch_id');
    }
}