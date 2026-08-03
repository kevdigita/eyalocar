<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;
    protected $fillable = [
        'driver_lastname',
        'driver_firstname',
        'driver_city',
        'driver_year',
        'driver_address',
        'driver_phone_number',
        'driver_type',
        'driver_email',
        'driver_photo',
        'driver_permis',
        'driver_cip',
        'driver_user',
        'driver_status',
    ];
}
