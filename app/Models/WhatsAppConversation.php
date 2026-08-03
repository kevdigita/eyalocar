<?php

namespace App\Models;

use App\Enums\ConversationState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WhatsAppConversation extends Model
{
    use HasFactory;
    protected $table = 'whatsapp_conversations'; // exactement le nom dans ta DB

    protected $fillable = [
        'phone_number',
        'state',
        'context',
        'last_interaction_at',
        'is_active',
    ];

    protected $casts = [
        'context' => 'array',
        'last_interaction_at' => 'datetime',
        'is_active' => 'boolean',
        'state' => ConversationState::class,
    ];

    // ========== RELATIONS ==========

    public function messages(): HasMany
    {
        return $this->hasMany(WhatsAppMessage::class, 'conversation_id');
    }

    public function carRequests(): HasMany
    {
        return $this->hasMany(RequestCar::class, 'whatsapp_conversation_id');
    }

    public function driverRequests(): HasMany
    {
        return $this->hasMany(RequestDriver::class, 'whatsapp_conversation_id');
    }

    // ========== MÉTHODES UTILITAIRES ==========

    /**
     * Met à jour le contexte de la conversation
     */
    public function updateContext(array $data): void
    {
        $context = $this->context ?? [];
        $this->update([
            'context' => array_merge($context, $data),
            'last_interaction_at' => now(),
        ]);
    }

    /**
     * Change l'état de la conversation
     */
    public function setState(ConversationState $state): void
    {
        $this->update([
            'state' => $state,
            'last_interaction_at' => now(),
        ]);
    }

    /**
     * Réinitialise la conversation
     */
    public function resetConversation(): void
    {
        $this->update([
            'state' => ConversationState::INITIAL,
            'context' => [],
            'last_interaction_at' => now(),
        ]);
    }

    /**
     * Vérifie si la conversation est expirée
     */
    public function isExpired(): bool
    {
        $timeout = config('ultramsg.conversation_timeout', 1440); // minutes
        return $this->last_interaction_at
            && $this->last_interaction_at->diffInMinutes(now()) > $timeout;
    }
}
