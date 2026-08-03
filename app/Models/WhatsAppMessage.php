<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppMessage extends Model
{
    use HasFactory;

    protected $table = 'whatsapp_messages'; // exactement le nom dans ta DB
    protected $fillable = [
        'conversation_id',
        'direction',
        'message',
        'message_id',
        'delivered',
        'sent_at',
    ];

    protected $casts = [
        'delivered' => 'boolean',
        'sent_at' => 'datetime',
    ];

    // ========== RELATIONS ==========

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(WhatsAppConversation::class, 'conversation_id');
    }

    // ========== SCOPES ==========

    public function scopeInbound($query)
    {
        return $query->where('direction', 'inbound');
    }

    public function scopeOutbound($query)
    {
        return $query->where('direction', 'outbound');
    }

    public function scopeDelivered($query)
    {
        return $query->where('delivered', true);
    }
}
