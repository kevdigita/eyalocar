<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppFleetRequest extends Model
{
    use HasFactory;
protected $table = "whatsapp_fleet_requests";

    protected $fillable = [
        'user_id',
        'phone_number',
        'email',
        'request_type',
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

    public function scopeInsuranceReminder($query)
    {
        return $query->where('request_type', 'insurance_reminder');
    }

    public function scopePartsRenewal($query)
    {
        return $query->where('request_type', 'parts_renewal');
    }
}
