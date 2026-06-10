<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineOrder extends Model
{
    protected $fillable = [
        'customer_name',
        'phone_number',
        'order_type',
        'ktp_image',
        'medicine_id',
        'quantity',
        'total_price',
        'status',
    ];
}
