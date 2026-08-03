<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_name',
        'car_reg_no',
        'car_price_by_staff',
        'car_price',
        'car_owner',
        'car_features',
        'car_year',
        'car_status',
        'car_category', // FOREIGN KEY
        'car_exterior_img',
        'car_interior_img',
        'car_front_img',
        'car_rear_img',
    ];
}
