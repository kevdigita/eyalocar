<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'minimum_paiement',
        'pourcentage_bonus',
        'limite_bonus',
        'expiration_bonus'
    ];
}
