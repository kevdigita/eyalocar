<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_booking',
        'payment_method',
        'payment_amount',
        'payment_reference',
        'payment_status',
        'admin_validation',
        'payment_date'
    ];
}
