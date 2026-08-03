<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livreur extends Model
{
    protected $fillable = [
        'user_id',
        'phone_number',
        'vehicle_type',
        'vehicle_plate',
        'is_available',
        'status',
        'latitude',
        'longitude',
        'last_position_at',
        'notes',
    ];

    protected $casts = [
        'is_available'     => 'boolean',
        'latitude'         => 'decimal:8',
        'longitude'        => 'decimal:8',
        'last_position_at' => 'datetime',
    ];

    // ========== RELATIONS ==========

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function livraisons(): HasMany
    {
        return $this->hasMany(Livraison::class);
    }

    public function positions(): HasMany
    {
        return $this->hasMany(LivreurPosition::class);
    }

    // ========== SCOPES ==========

    public function scopeActif($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeDisponible($query)
    {
        return $query->where('is_available', true)->where('status', 'active');
    }

    // ========== HELPERS ==========

    public function getVehicleTypeLabelAttribute(): string
    {
        return match($this->vehicle_type) {
            'moto'        => '🏍️ Moto',
            'tricycle'    => '🛺 Tricycle',
            'fourgonnette'=> '🚐 Fourgonnette',
            default       => $this->vehicle_type,
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active'    => 'Actif',
            'inactive'  => 'Inactif',
            'suspended' => 'Suspendu',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active'    => 'success',
            'inactive'  => 'secondary',
            'suspended' => 'danger',
            default     => 'secondary',
        };
    }

    /**
     * Met à jour la position GPS du livreur
     */
    public function updatePosition(float $lat, float $lng, ?int $livraisonId = null): void
    {
        $this->update([
            'latitude'         => $lat,
            'longitude'        => $lng,
            'last_position_at' => now(),
        ]);

        // Enregistrer l'historique
        LivreurPosition::create([
            'livreur_id'    => $this->id,
            'livraison_id'  => $livraisonId,
            'latitude'      => $lat,
            'longitude'     => $lng,
            'recorded_at'   => now(),
        ]);
    }
}
