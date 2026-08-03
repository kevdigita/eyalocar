<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppConversation;
use App\Models\WhatsAppMessage;
use App\Services\WhatsApp\ConversationStateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function __construct(
        private ConversationStateService $conversationService
    ) {}

    public function handle(Request $request)
    {
    Log::info('Webhook handle called', [
        'method'     => $request->method(),
        'all_query'  => $request->query(),
        'all_input'  => $request->all(),
        'user_agent' => $request->userAgent(),
    ]);
        if ($request->isMethod('get')) {
            return $this->verify($request);
        }

        return $this->handleWebhook($request);
    }

    // =========================================================================
    // VÉRIFICATION WEBHOOK (GET)
    // =========================================================================

    public function verify(Request $request)
    {
        $verifyToken = env('WHATSAPP_WEBHOOK_VERIFY_TOKEN');
        $mode        = $request->input('hub.mode')         ?? $request->query('hub_mode');
        $token       = $request->input('hub.verify_token') ?? $request->query('hub_verify_token');
        $challenge   = $request->input('hub.challenge')    ?? $request->query('hub_challenge');

        Log::info('WhatsApp webhook verification requested', [
            'mode'     => $mode,
            'ip'       => $request->ip(),
            'token_ok' => $token === $verifyToken,
            'all_query' => $request->query(),
        ]);

        if ($mode === 'subscribe' && $token === $verifyToken) {
            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response()->json(['error' => 'Forbidden'], 403);
    }

    public function handleWebhook(Request $request)
    {
        try {
        $raw     = $request->getContent();
        $payload = json_decode($raw, true);

        // ✅ Ping de test Meta (payload vide ou null)
        if (empty($payload)) {
            Log::info('WhatsApp: ping reçu (payload vide)', ['ip' => $request->ip()]);
            return response()->json(['status' => 'ok'], 200);
        }

            Log::info('WhatsApp webhook received', ['ip' => $request->ip()]);

            // ── Format direct Postman (field + value à la racine) ──────────
            if (isset($payload['field'], $payload['value'])) {
                if (($payload['field'] ?? '') === 'messages') {
                    $this->processChangeValue($payload['value'] ?? []);
                }
                return response()->json(['status' => 'ok'], 200);
            }

            // ── Format Cloud API standard ──────────────────────────────────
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

            return response()->json(['status' => 'ok'], 200);

        } catch (\Exception $e) {
            Log::error('WhatsApp webhook error', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
            ]);
            return response()->json(['status' => 'error'], 200);
        }
    }

    // =========================================================================
    // TRAITEMENT D'UN BLOC VALUE
    // =========================================================================

    private function processChangeValue(array $value): void
    {
        $messages = $value['messages'] ?? [];

        if (empty($messages)) {
            Log::debug('WhatsApp: no messages in value (status update)');
            return;
        }

        // Indexer les contacts par wa_id ET par user_id (format Postman)
        $contactsByWaId = [];
        foreach ($value['contacts'] ?? [] as $contact) {
            if (!empty($contact['wa_id']))   $contactsByWaId[$contact['wa_id']]   = $contact;
            if (!empty($contact['user_id'])) $contactsByWaId[$contact['user_id']] = $contact;
        }

        foreach ($messages as $messageData) {
            $this->processSingleMessage($messageData, $contactsByWaId);
        }
    }

    private function processSingleMessage(array $messageData, array $contactsByWaId): void
    {
        if (!$this->isValidInboundMessage($messageData)) {
            Log::debug('WhatsApp message skipped', [
                'type'           => $messageData['type']          ?? 'unknown',
                'id'             => $messageData['id']            ?? null,
                'has_from'       => isset($messageData['from']),
                'has_from_user'  => isset($messageData['from_user_id']),
            ]);
            return;
        }

        $rawSenderId  = $messageData['from'] ?? $messageData['from_user_id'] ?? '';
        $messageText  = $messageData['text']['body'] ?? '';
        $whatsappName = $this->extractWhatsAppName($messageData, $contactsByWaId);
        $messageId    = $messageData['id'] ?? null;

        // ── Normalisation du numéro ────────────────────────────────────────
        // Gère l'ancien format béninois (8 chiffres) ET le nouveau (10 chiffres)
        // introduit le 31 octobre 2024 par l'ARCEP-Bénin.
        $phoneNumber = $this->normalizeBeninPhone($rawSenderId);

        if (empty($phoneNumber) || empty($messageText)) {
            Log::warning('WhatsApp: missing phone or body', [
                'raw_sender' => $rawSenderId,
                'has_body'   => !empty($messageText),
            ]);
            return;
        }

        Log::info('WhatsApp inbound message', [
            'phone'   => $this->maskPhone($phoneNumber),
            'name'    => $whatsappName,
            'preview' => substr($messageText, 0, 50),
            'wamid'   => $messageId,
        ]);

        // Recherche ou création avec gestion de la migration béninoise
        $conversation = $this->findOrCreateConversation($phoneNumber, $whatsappName);

        if ($whatsappName && empty($conversation->context['whatsapp_name'])) {
            $conversation->updateContext(['whatsapp_name' => $whatsappName]);
        }

        if ($conversation->isExpired()) {
            Log::info('Conversation expired, resetting', [
                'phone' => $this->maskPhone($phoneNumber),
            ]);
            $conversation->resetConversation();
            if ($whatsappName) {
                $conversation->updateContext(['whatsapp_name' => $whatsappName]);
            }
        }

        WhatsAppMessage::create([
            'conversation_id' => $conversation->id,
            'direction'       => 'inbound',
            'message'         => $messageText,
            'message_id'      => $messageId,
        ]);

        $this->conversationService->processMessage($conversation, $messageText);

        Log::info('Message processed', [
            'conversation_id' => $conversation->id,
            'new_state'       => $conversation->fresh()->state->value,
        ]);
    }

    // =========================================================================
    // NORMALISATION DES NUMÉROS BÉNINOIS
    //
    // Historique de la numérotation au Bénin :
    // ─ Jusqu'au 30/10/2024 : numéros à 8 chiffres locaux  → +229 XXXXXXXX
    // ─ Depuis le 31/10/2024 : numéros à 10 chiffres locaux → +229 01XXXXXXXX
    //   (l'ARCEP a ajouté le préfixe "01" devant chaque numéro existant)
    // ─ WhatsApp/Telegram ont migré à partir du 3 décembre 2024.
    //
    // WhatsApp Cloud API envoie les numéros en E.164 sans "+".
    //
    // Formats possibles reçus :
    //   "22901XXXXXXXX"  → nouveau format canonique (13 chiffres)
    //   "229XXXXXXXX"    → ancien format (11 chiffres) → à migrer
    //   "01XXXXXXXX"     → local nouveau format (10 chiffres, sans indicatif)
    //   "XXXXXXXX"       → local ancien format  (8 chiffres, sans indicatif)
    //   "US.xxxx"        → identifiant Postman non numérique → passé tel quel
    //
    // Format canonique stocké en base : "22901XXXXXXXX" (13 chiffres, sans "+")
    // =========================================================================

    /**
     * Normalise n'importe quel format de numéro béninois vers le format canonique.
     * Les identifiants non-numériques (format Postman US.xxx) sont retournés tels quels.
     * Les numéros d'autres pays sont retournés normalisés (juste les chiffres).
     */
    private function normalizeBeninPhone(string $raw): string
    {
        // Identifiants non-numériques (format Postman) → passer tel quel
        if (!preg_match('/^[\+\d\s\-\(\)]+$/', $raw)) {
            return $raw;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);

        if (empty($digits)) {
            return '';
        }

        // ── Numéro avec indicatif béninois 229 ────────────────────────────
        if (str_starts_with($digits, '229')) {
            $local = substr($digits, 3); // partie après "229"

            // Nouveau format : 229 + 01 + 8 chiffres = 13 chiffres
            // Ex : "22901965432XX" → déjà canonique
            if (strlen($local) === 10 && str_starts_with($local, '01')) {
                return $digits;
            }

            // Ancien format : 229 + 8 chiffres = 11 chiffres
            // Ex : "229965432XX" → "22901965432XX"
            if (strlen($local) === 8) {
                Log::debug('Benin phone: old 8-digit → adding 01 prefix', [
                    'masked_old' => $this->maskPhone($digits),
                    'masked_new' => $this->maskPhone('22901' . $local),
                ]);
                return '22901' . $local;
            }

            // Longueur inattendue : retourner brut pour ne pas perdre le message
            Log::warning('Benin phone: unexpected local length', [
                'local_length' => strlen($local),
                'masked'       => $this->maskPhone($digits),
            ]);
            return $digits;
        }

        // ── Numéro local nouveau format : 01XXXXXXXX (10 chiffres) ────────
        if (str_starts_with($digits, '01') && strlen($digits) === 10) {
            return '229' . $digits; // → "22901XXXXXXXX"
        }

        // ── Numéro local ancien format : XXXXXXXX (8 chiffres) ────────────
        if (strlen($digits) === 8) {
            return '22901' . $digits; // → "22901XXXXXXXX"
        }

        // ── Autre pays ou format inconnu : retourner normalisé ─────────────
        return $digits;
    }

    /**
     * Trouve ou crée une conversation en gérant la migration béninoise.
     *
     * Stratégie :
     *   1. Chercher par numéro canonique normalisé (nouveau format "22901...")
     *   2. Si introuvable ET numéro béninois → chercher l'ancien format en base
     *      et migrer silencieusement la ligne vers le nouveau format
     *   3. Sinon créer une nouvelle conversation
     *
     * Cela garantit qu'un utilisateur dont le numéro était enregistré en base
     * sous l'ancien format (avant la migration ARCEP d'oct. 2024) retrouvera
     * son historique de conversation sans rupture.
     */
    private function findOrCreateConversation(
        string $phoneNumber,
        ?string $whatsappName
    ): WhatsAppConversation {

        // 1. Recherche par numéro normalisé (cas normal)
        $conversation = WhatsAppConversation::where('phone_number', $phoneNumber)->first();

        if ($conversation) {
            $conversation->update(['last_interaction_at' => now()]);
            return $conversation;
        }

        // 2. Migration transparente : numéro béninois nouveau format → chercher ancien
        //    Nouveau format : "22901XXXXXXXX" (13 chiffres)
        //    Ancien format  : "229XXXXXXXX"   (11 chiffres) = "229" + 8 chiffres locaux
        if (str_starts_with($phoneNumber, '22901') && strlen($phoneNumber) === 13) {
            $oldFormat = '229' . substr($phoneNumber, 5); // retirer "01" entre "229" et les 8 chiffres

            $legacyConversation = WhatsAppConversation::where('phone_number', $oldFormat)->first();

            if ($legacyConversation) {
                Log::info('Benin phone: migrating conversation phone_number', [
                    'old' => $this->maskPhone($oldFormat),
                    'new' => $this->maskPhone($phoneNumber),
                    'conversation_id' => $legacyConversation->id,
                ]);
                $legacyConversation->update([
                    'phone_number'        => $phoneNumber,
                    'last_interaction_at' => now(),
                ]);
                return $legacyConversation->fresh();
            }
        }

        // 3. Nouvelle conversation
        return WhatsAppConversation::create([
            'phone_number'        => $phoneNumber,
            'state'               => 'initial',
            'context'             => ['whatsapp_name' => $whatsappName],
            'is_active'           => true,
            'last_interaction_at' => now(),
        ]);
    }

    // =========================================================================
    // VALIDATION & EXTRACTION
    // =========================================================================

    /**
     * Accepte les messages de type "text" avec body non vide.
     * L'expéditeur peut être identifié par "from" (Cloud API) ou "from_user_id" (Postman).
     */
    private function isValidInboundMessage(array $data): bool
    {
        if (($data['type'] ?? '') !== 'text') return false;
        if (empty($data['text']['body'] ?? '')) return false;

        return !empty($data['from'] ?? '') || !empty($data['from_user_id'] ?? '');
    }

    private function extractWhatsAppName(array $messageData, array $contactsByWaId): ?string
    {
        $senderId = $messageData['from'] ?? $messageData['from_user_id'] ?? null;
        $contact  = $contactsByWaId[$senderId] ?? null;

        if (!$contact) return null;

        $name = $contact['profile']['name'] ?? null;
        if ($name && !empty(trim($name))) {
            return $this->cleanWhatsAppName(trim($name));
        }

        return null;
    }

    private function cleanWhatsAppName(string $name): string
    {
        $cleaned = preg_replace('/[\x{1F600}-\x{1F64F}]/u', '', $name);
        $cleaned = preg_replace('/[\x{1F300}-\x{1F5FF}]/u', '', $cleaned);
        $cleaned = preg_replace('/[\x{1F680}-\x{1F6FF}]/u', '', $cleaned);
        $cleaned = preg_replace('/[\x{2600}-\x{26FF}]/u',   '', $cleaned);
        $cleaned = preg_replace('/[\x{2700}-\x{27BF}]/u',   '', $cleaned);
        $cleaned = preg_replace('/[\x{1F900}-\x{1F9FF}]/u', '', $cleaned);
        $cleaned = preg_replace('/[^a-zA-ZÀ-ÿ\s\-\']/',    '', $cleaned);
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);
        return trim($cleaned);
    }

    // =========================================================================
    // UTILITAIRES
    // =========================================================================

    private function maskPhone(string $phone): string
    {
        return '****' . substr($phone, -4);
    }
}
