<?php

namespace App\Models;

use App\Enums\ServiceType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequest extends Model
{
    protected $fillable = [
        'conversation_id',
        'service_type',
        'sub_service',
        'data',
        'status',
        'admin_notified',
    ];

    protected $casts = [
        'data' => 'array',
        'admin_notified' => 'boolean',
        'service_type' => ServiceType::class,
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(WhatsAppConversation::class, 'conversation_id');
    }
}
