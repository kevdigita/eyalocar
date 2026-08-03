<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class LivreurPosition extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'livreur_id',
        'livraison_id',
        'latitude',
        'longitude',
        'vitesse_kmh',
        'recorded_at',
    ];

    protected $casts = [
        'latitude'    => 'decimal:8',
        'longitude'   => 'decimal:8',
        'vitesse_kmh' => 'decimal:2',
        'recorded_at' => 'datetime',
    ];

    public function livreur(): BelongsTo
    {
        return $this->belongsTo(Livreur::class);
    }

    public function livraison(): BelongsTo
    {
        return $this->belongsTo(Livraison::class);
    }
}
