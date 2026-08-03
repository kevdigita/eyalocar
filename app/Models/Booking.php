<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_car',
        'booking_status',
        'booking_user',
        'booking_price',
        'booking_days',
        'booking_date',
        'booking_society',
        'booking_phone_number',
        'booking_ifu',
        'booking_amount',
        'booking_le',
        'booking_ld',
        'booking_he',
        'booking_de',
        'booking_dd',
        'booking_circuit',
        'request_id'        
    ];
}
