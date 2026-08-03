<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alerte extends Model
{
    use HasFactory;

    protected $fillable = [
        'alerte_email',
        'alerte_type',
        'alerte_name',
        'alerte_date',
        'alerte_status',
        'alerte_car_informations',
        'alerte_telephone'
    ];
}
