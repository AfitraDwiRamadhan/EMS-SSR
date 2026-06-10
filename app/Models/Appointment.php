<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_name',
        'phone_number',
        'doctor_type',
        'specialization',
        'appointment_date',
        'discord',
        'ktp_image',
        'complaint',
        'status',
    ];
}
