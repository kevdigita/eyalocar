<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppPickupRequest extends Model
{
    use HasFactory;
protected $table = "whatsapp_pickup_requests";
    protected $fillable = [
        'user_id',
        'phone_number',
        'pickup_location',
        'client_type',
        'whatsapp_conversation_id',
        'status',
        'admin_notified_at',
        'notes',
    ];

    protected $casts = [
        'admin_notified_at' => 'datetime',
    ];

    // ========== RELATIONS ==========

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function whatsappConversation(): BelongsTo
    {
        return $this->belongsTo(WhatsAppConversation::class, 'whatsapp_conversation_id');
    }

    // ========== SCOPES ==========

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeAirport($query)
    {
        return $query->where('pickup_location', 'airport');
    }

    public function scopeIndividual($query)
    {
        return $query->where('client_type', 'individual');
    }

    public function scopeCorporate($query)
    {
        return $query->where('client_type', 'corporate');
    }
}
