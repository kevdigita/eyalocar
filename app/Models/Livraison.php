<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Livraison extends Model
{
    protected $fillable = [
        'client_id', 'livreur_id',
        'depart_lat', 'depart_lng', 'depart_ville', 'depart_quartier', 'depart_adresse', 'depart_contact',
        'arrivee_lat', 'arrivee_lng', 'arrivee_ville', 'arrivee_quartier', 'arrivee_adresse', 'arrivee_contact',
        'vehicle_type', 'distance_km', 'prix_par_km_applique', 'montant_total',
        'status', 'notes', 'reference',
        'assigned_at', 'accepted_at', 'picked_up_at', 'delivered_at', 'cancelled_at', 'cancel_reason',
    ];

    protected $casts = [
        'depart_lat'  => 'decimal:8', 'depart_lng'  => 'decimal:8',
        'arrivee_lat' => 'decimal:8', 'arrivee_lng' => 'decimal:8',
        'distance_km' => 'decimal:2',
        'montant_total' => 'decimal:2',
        'assigned_at'  => 'datetime', 'accepted_at'  => 'datetime',
        'picked_up_at' => 'datetime', 'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // ========== BOOT ==========

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->reference)) {
                $model->reference = 'LIV-' . strtoupper(Str::random(8));
            }
        });
    }

    // ========== RELATIONS ==========

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function livreur(): BelongsTo
    {
        return $this->belongsTo(Livreur::class);
    }

    public function positions(): HasMany
    {
        return $this->hasMany(LivreurPosition::class);
    }

    // ========== SCOPES ==========

    public function scopeEnAttente($query)    { return $query->where('status', 'pending'); }
    public function scopeEnCours($query)      { return $query->whereIn('status', ['assigned','accepted','picked_up']); }
    public function scopeTerminees($query)    { return $query->where('status', 'delivered'); }
    public function scopeAnnulees($query)     { return $query->where('status', 'cancelled'); }

    // ========== HELPERS ==========

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'En attente',
            'assigned'  => 'Assigné',
            'accepted'  => 'Accepté',
            'picked_up' => 'En cours de livraison',
            'delivered' => 'Livré',
            'cancelled' => 'Annulé',
            default     => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'warning',
            'assigned'  => 'info',
            'accepted'  => 'primary',
            'picked_up' => 'secondary',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default     => 'secondary',
        };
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

    public function getDepartResumeAttribute(): string
    {
        return implode(', ', array_filter([
            $this->depart_quartier,
            $this->depart_ville,
        ]));
    }

    public function getArriveeResumeAttribute(): string
    {
        return implode(', ', array_filter([
            $this->arrivee_quartier,
            $this->arrivee_ville,
        ]));
    }

    /**
     * Calcule le montant total = distance × prix/km uniquement (pas de frais fixes)
     */
    public static function calculerMontant(string $vehicleType, float $distanceKm): array
    {
        $tarif = LivraisonTarif::where('vehicle_type', $vehicleType)->first();

        if (!$tarif) {
            return ['prix_par_km' => 0, 'total' => 0];
        }

        $total = $distanceKm * $tarif->prix_par_km;

        return [
            'prix_par_km' => (float) $tarif->prix_par_km,
            'total'       => round($total, 0),
        ];
    }

    /**
     * Dernière position connue du livreur pour cette livraison
     */
    public function dernierePosition(): ?LivreurPosition
    {
        return $this->positions()->latest('recorded_at')->first();
    }
}
