<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RRDriver extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'driver_id',
        'status'
    ];
}
