<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessWhatsAppMessageJob;
use App\Models\WhatsAppConversation;
use App\Models\WhatsAppMessage;
use App\Services\WhatsApp\MessageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * WhatsAppWebhookController
 *
 * ─────────────────────────────────────────────────────────────
 * RÈGLE ABSOLUE DES WEBHOOKS WHATSAPP :
 *   Meta attend un HTTP 200 OK en moins de 20 secondes.
 *   Dépassement → re-livraison → boucle infinie.
 *
 *   Ce controller :
 *     1. Valide le payload         (< 5 ms)
 *     2. Persiste le message en DB (< 20 ms)
 *     3. Dispatch un Job en queue  (< 5 ms)
 *     4. Répond 200 OK IMMÉDIATEMENT
 *
 *   AUCUN sleep(), AUCUN appel HTTP vers Meta, AUCUN traitement
 *   conversationnel dans ce controller.
 * ─────────────────────────────────────────────────────────────
 */
class WhatsAppWebhookController extends Controller
{
    public function __construct(
        private MessageService $messageService
    ) {}

    // =========================================================================
    // POINT D'ENTRÉE
    // =========================================================================

    public function handle(Request $request)
    {
        return $request->isMethod('get')
            ? $this->verify($request)
            : $this->handleWebhook($request);
    }

    // =========================================================================
    // VÉRIFICATION WEBHOOK (GET)
    // Meta : GET ?hub.mode=subscribe&hub.verify_token=xxx&hub.challenge=yyy
    // =========================================================================

    public function verify(Request $request)
    {
        $verifyToken = config('whatsapp.webhook_verify_token');

        $mode      = $request->query('hub_mode');
        $token     = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        Log::channel('whatsapp')->info('[Webhook] Verification requested', [
            'mode'     => $mode,
            'ip'       => $request->ip(),
            'token_ok' => $token === $verifyToken,
        ]);

        if ($mode === 'subscribe' && $token === $verifyToken) {
            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        Log::channel('whatsapp')->warning('[Webhook] Verification failed', [
            'mode'  => $mode,
            'token' => substr($token ?? '', 0, 6) . '***',
        ]);

        return response()->json(['error' => 'Forbidden'], 403);
    }

    // =========================================================================
    // RÉCEPTION DES MESSAGES (POST)
    // =========================================================================

    public function handleWebhook(Request $request)
    {
        try {
            $payload = $request->all();

            Log::channel('whatsapp')->debug('[Webhook] Received', [
                'ip'     => $request->ip(),
                'object' => $payload['object'] ?? 'unknown',
            ]);

            if (($payload['object'] ?? '') !== 'whatsapp_business_account') {
                return response()->json(['status' => 'ignored'], 200);
            }

            foreach ($payload['entry'] ?? [] as $entry) {
                foreach ($entry['changes'] ?? [] as $change) {
                    if (($change['field'] ?? '') !== 'messages') {
                        continue;
                    }
                    $this->processChangeValue($change['value'] ?? []);
                }
            }

        } catch (\Exception $e) {
            // On log mais on répond TOUJOURS 200 pour éviter les boucles Meta
            Log::channel('whatsapp')->error('[Webhook] Exception', [
                'error' => $e->getMessage(),
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
            ]);
        }

        return response()->json(['status' => 'ok'], 200);
    }

    // =========================================================================
    // TRAITEMENT INTERNE
    // =========================================================================

    private function processChangeValue(array $value): void
    {
        $messages = $value['messages'] ?? [];

        // Pas de messages = statut (delivered, read…) → ignorer
        if (empty($messages)) {
            return;
        }

        // Index contacts par wa_id pour accès O(1)
        $contactsByWaId = [];
        foreach ($value['contacts'] ?? [] as $contact) {
            if ($waId = ($contact['wa_id'] ?? null)) {
                $contactsByWaId[$waId] = $contact;
            }
        }

        foreach ($messages as $messageData) {
            $this->processSingleMessage($messageData, $contactsByWaId);
        }
    }

    private function processSingleMessage(array $messageData, array $contactsByWaId): void
    {
        // Seuls les messages texte sont traités
        if (!$this->isValidInboundMessage($messageData)) {
            Log::channel('whatsapp')->debug('[Webhook] Message ignored (non-text)', [
                'type' => $messageData['type'] ?? 'unknown',
                'id'   => $messageData['id'] ?? null,
            ]);
            return;
        }

        $phoneNumber  = $this->extractPhoneNumber($messageData);
        $messageText  = $this->extractMessageText($messageData);
        $whatsappName = $this->extractWhatsAppName($messageData, $contactsByWaId);
        $messageId    = $messageData['id'] ?? null;

        if (empty($phoneNumber) || empty($messageText)) {
            Log::channel('whatsapp')->warning('[Webhook] Missing phone or body — skipped', [
                'phone'      => $phoneNumber,
                'has_body'   => !empty($messageText),
                'message_id' => $messageId,
            ]);
            return;
        }

        Log::channel('whatsapp')->info('[Webhook] Inbound message', [
            'phone'   => $this->maskPhone($phoneNumber),
            'name'    => $whatsappName,
            'preview' => mb_substr($messageText, 0, 60),
            'wamid'   => $messageId,
        ]);

        // ── 1. Trouver ou créer la conversation ──────────────────────────────
        $conversation = WhatsAppConversation::firstOrCreate(
            ['phone_number' => $phoneNumber],
            [
                'state'               => 'initial',
                'context'             => ['whatsapp_name' => $whatsappName],
                'is_active'           => true,
                'last_interaction_at' => now(),
            ]
        );

        if ($whatsappName && empty($conversation->context['whatsapp_name'])) {
            $conversation->updateContext(['whatsapp_name' => $whatsappName]);
        }

        if ($conversation->isExpired()) {
            Log::channel('whatsapp')->info('[Webhook] Conversation expired — resetting', [
                'phone' => $this->maskPhone($phoneNumber),
            ]);
            $conversation->resetConversation();
            if ($whatsappName) {
                $conversation->updateContext(['whatsapp_name' => $whatsappName]);
            }
        }

        // ── 2. Persister le message entrant (simple INSERT, < 20 ms) ─────────
        $inboundMessage = WhatsAppMessage::create([
            'conversation_id' => $conversation->id,
            'direction'       => 'inbound',
            'message'         => $messageText,
            'message_id'      => $messageId,
        ]);

        // Coches bleues — appel HTTP léger, non bloquant pour le 200
        if ($messageId) {
            $this->messageService->markAsRead($messageId);
        }

        Log::channel('whatsapp')->info('[Webhook] Message saved — dispatching job', [
            'db_id'           => $inboundMessage->id,
            'conversation_id' => $conversation->id,
        ]);

        // ── 3. Dispatcher le Job — TOUTE la logique conversationnelle ────────
        //    Le webhook retourne 200 juste après ce dispatch (< 5 ms).
        ProcessWhatsAppMessageJob::dispatch($conversation, $messageText)
            ->onQueue('whatsapp');
    }

    // =========================================================================
    // VALIDATION & EXTRACTION
    // =========================================================================

    private function isValidInboundMessage(array $data): bool
    {
        return ($data['type'] ?? '') === 'text'
            && !empty($data['text']['body'] ?? '')
            && !empty($data['from'] ?? '');
    }

    private function extractPhoneNumber(array $data): string
    {
        return preg_replace('/[^0-9]/', '', $data['from'] ?? '');
    }

    private function extractMessageText(array $data): string
    {
        return trim($data['text']['body'] ?? '');
    }

    private function extractWhatsAppName(array $messageData, array $contactsByWaId): ?string
    {
        $from    = $messageData['from'] ?? null;
        $contact = $contactsByWaId[$from] ?? null;

        if (!$contact) {
            return null;
        }

        $name = trim($contact['profile']['name'] ?? '');

        return !empty($name) ? $this->cleanWhatsAppName($name) : null;
    }

    private function cleanWhatsAppName(string $name): string
    {
        $cleaned = preg_replace('/[\x{1F600}-\x{1F64F}]/u', '', $name);
        $cleaned = preg_replace('/[\x{1F300}-\x{1F5FF}]/u', '', $cleaned);
        $cleaned = preg_replace('/[\x{1F680}-\x{1F6FF}]/u', '', $cleaned);
        $cleaned = preg_replace('/[\x{2600}-\x{26FF}]/u',   '', $cleaned);
        $cleaned = preg_replace('/[\x{2700}-\x{27BF}]/u',   '', $cleaned);
        $cleaned = preg_replace('/[\x{1F900}-\x{1F9FF}]/u', '', $cleaned);
        $cleaned = preg_replace('/[^a-zA-ZÀ-ÿ\s\-\']/u', '', $cleaned);
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);

        return trim($cleaned);
    }

    private function maskPhone(string $phone): string
    {
        return '****' . substr($phone, -4);
    }
}
