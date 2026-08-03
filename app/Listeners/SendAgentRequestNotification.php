<?php

namespace App\Listeners;

use App\Events\AgentRequestReceived;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendAgentRequestNotification
{
    /**
     * Handle the event.
     */
    public function handle(AgentRequestReceived $event): void
    {
        $conversation = $event->conversation;

        try {
            // Envoyer l'email à l'admin avec PRIORITÉ HAUTE
            Mail::send('emails.agent-request-notification', ['conversation' => $conversation], function ($message) {
                $message->to(config('mail.admin_email'))
                        ->subject('🚨 URGENT - Demande d\'agent WhatsApp')
                        ->priority(1); // Priorité haute
            });

            Log::info('Agent request notification sent', [
                'conversation_id' => $conversation->id,
                'phone' => $conversation->phone_number,
                'state' => $conversation->state->value,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send agent request notification', [
                'conversation_id' => $conversation->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
