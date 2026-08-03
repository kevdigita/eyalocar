<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RRGuide extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'guide_id',
        'status',
    ];
}
