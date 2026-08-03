<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LivraisonTarif extends Model
{
    protected $fillable = [
        'vehicle_type',
        'prix_par_km',
        'is_active',
        'updated_by',
    ];

    protected $casts = [
        'prix_par_km' => 'decimal:2',
        'is_active'   => 'boolean',
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getVehicleTypeLabelAttribute(): string
    {
        return match($this->vehicle_type) {
            'moto'         => '🏍️ Moto',
            'tricycle'     => '🛺 Tricycle',
            'fourgonnette' => '🚐 Fourgonnette',
            default        => $this->vehicle_type,
        };
    }

    /**
     * Retourne les tarifs en tableau associatif pour usage JS/PHP.
     * Remplace l'ancien toArray() qui entrait en conflit avec la méthode Eloquent.
     */
    public static function getTarifs(): array
    {
        return self::all()->keyBy('vehicle_type')->map(function ($tarif) {
            return [
                'prix_par_km' => (float) $tarif->prix_par_km,
            ];
        })->toArray();
    }
}
