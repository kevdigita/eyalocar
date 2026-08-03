<?php

namespace App\Jobs;

use App\Models\WhatsAppConversation;
use App\Services\WhatsApp\ConversationStateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * ProcessWhatsAppMessageJob
 *
 * Traite un message entrant WhatsApp de façon asynchrone.
 *
 * Le webhook répond 200 à Meta IMMÉDIATEMENT après avoir dispatché ce job.
 * Tout le traitement métier (NLP, états, envois) se fait ici, dans le worker.
 *
 * Timeout : 120 s (conversation complète avec délais de queue internes)
 * Tries   : 1  (Meta gère sa propre re-livraison si besoin ; on évite les doublons)
 */
class ProcessWhatsAppMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 120;
    public int $tries   = 1;

    public function __construct(
        public readonly WhatsAppConversation $conversation,
        public readonly string $messageText
    ) {
        $this->onQueue('whatsapp');
    }

    public function handle(ConversationStateService $conversationService): void
    {
        Log::channel('whatsapp')->info('ProcessWhatsAppMessageJob started', [
            'conversation_id' => $this->conversation->id,
            'phone'           => '****' . substr($this->conversation->phone_number, -4),
            'preview'         => substr($this->messageText, 0, 50),
        ]);

        $conversationService->processMessage($this->conversation, $this->messageText);

        Log::channel('whatsapp')->info('ProcessWhatsAppMessageJob done', [
            'conversation_id' => $this->conversation->id,
            'new_state'       => $this->conversation->fresh()->state->value,
        ]);
    }

    public function failed(\Throwable $e): void
    {
        Log::channel('whatsapp')->error('ProcessWhatsAppMessageJob failed', [
            'conversation_id' => $this->conversation->id,
            'error'           => $e->getMessage(),
        ]);
    }
}
