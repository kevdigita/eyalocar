<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestCar extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'year_minimum',
        'year_maximum',
        'category_id',
        'budget',
        'status',
        // CHAMPS WHATSAPP
        'source',
        'phone_number',
        'rental_days',
        'whatsapp_conversation_id',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function whatsappConversation(): BelongsTo
    {
        return $this->belongsTo(WhatsAppConversation::class, 'whatsapp_conversation_id');
    }

    // ========== SCOPES ==========

    public function scopeFromWhatsApp($query)
    {
        return $query->where('source', 'whatsapp');
    }

    public function scopeFromWeb($query)
    {
        return $query->where('source', 'web');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeNotNotified($query)
    {
        return $query->whereNull('admin_notified_at');
    }
}
