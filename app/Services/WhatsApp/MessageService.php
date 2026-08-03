<?php

namespace App\Services\WhatsApp;

use App\Models\WhatsAppConversation;
use App\Models\WhatsAppMessage;
use App\Jobs\SendWhatsAppMessageJob;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;


class MessageService
{
    private string $baseUrl;
    private string $version;
    private string $phoneNumberId;
    private string $accessToken;

    public function __construct(
        private MessageVariationService $variationService
    ) {
        $this->baseUrl       = config('whatsapp.base_url', 'https://graph.facebook.com');
        $this->version       = config('whatsapp.api_version', 'v20.0');
        $this->phoneNumberId = config('whatsapp.phone_number_id');
        $this->accessToken   = config('whatsapp.access_token');
    }

    // =========================================================================
    // POINT D'ENTRÉE PRINCIPAL — appelé depuis un Job (worker), jamais depuis HTTP
    // =========================================================================
public function sendTemplateMessage(
    WhatsAppConversation $conversation,
    string $templateName,
    array $parameters
): bool {
    $url = $this->buildApiUrl('/messages');
    $to  = $this->formatPhoneNumber($conversation->phone_number);

    try {
        $response = Http::withToken($this->accessToken)
            ->timeout(15)
            ->post($url, [
                'messaging_product' => 'whatsapp',
                'recipient_type'    => 'individual',
                'to'                => $to,
                'type'              => 'template',
                'template'          => [
                    'name'     => $templateName,
                    'language' => ['code' => 'fr'],
                    'components' => [[
                        'type'       => 'body',
                        'parameters' => array_map(fn($p) => [
                            'type' => 'text',
                            'text' => (string) $p,
                        ], $parameters),
                    ]],
                ],
            ]);

        if ($response->successful()) {
            $messageId = $response->json('messages.0.id');

            WhatsAppMessage::create([
                'conversation_id' => $conversation->id,
                'direction'       => 'outbound',
                'message'         => "Template: {$templateName}",
                'message_id'      => $messageId,
                'delivered'       => true,
                'sent_at'         => now(),
            ]);

            Log::channel('whatsapp')->info('[TEMPLATE] Sent', [
                'phone'    => $this->maskPhone($conversation->phone_number),
                'template' => $templateName,
            ]);

            return true;
        }

        Log::channel('whatsapp')->error('[TEMPLATE] Failed', [
            'response' => $response->json(),
        ]);

        return false;

    } catch (\Exception $e) {
        Log::channel('whatsapp')->error('[TEMPLATE] Exception', [
            'error' => $e->getMessage(),
        ]);
        return false;
    }
}
    public function sendMessage(WhatsAppConversation $conversation, string $message): bool
    {
        // ── COUCHE 1 : Limite journalière ────────────────────────────────────
        if (!$this->checkDailyLimit()) {
            Log::channel('whatsapp')->warning('[MSG] Daily limit reached — rejected', [
                'phone' => $this->maskPhone($conversation->phone_number),
            ]);
            // Informer le client une seule fois par jour (flag cache)
            $notifKey = 'daily_limit_notified:' . now()->format('Y-m-d') . ':' . $conversation->phone_number;
            if (!Cache::has($notifKey)) {
                Cache::put($notifKey, true, now()->endOfDay());
                $this->sendSystemMessage(
                    $conversation->phone_number,
                    "⚠️ Nous avons atteint notre limite de messages pour aujourd'hui.\n"
                    . "Nous vous répondrons dès demain. Merci de votre patience 🙏"
                );
            }
            return false;
        }

        // ── COUCHE 2 : Limite horaire → différer ─────────────────────────────
        if (!$this->checkHourlyLimit()) {
            Log::channel('whatsapp')->info('[MSG] Hourly limit reached — queuing for next hour', [
                'phone' => $this->maskPhone($conversation->phone_number),
            ]);
            $delay = $this->secondsUntilNextHour();
            SendWhatsAppMessageJob::dispatch($conversation, $message)
                ->delay(now()->addSeconds($delay))
                ->onQueue('whatsapp_low');
            return true;
        }

        // ── COUCHE 3 : Éviter répétition ─────────────────────────────────────
        $message = $this->variationService->avoidRepetition($conversation->phone_number, $message);

        // ── COUCHE 4 : Touche humaine ─────────────────────────────────────────
        $message = $this->variationService->addHumanTouch($message);

        // ── COUCHE 5 : Délai humain plafonné à 6 s ───────────────────────────
        $this->applyHumanDelay($conversation->phone_number, $message);

        // ── COUCHE 6 : Rate limit inter-messages pour ce numéro ───────────────
        $this->enforceRateLimit($conversation->phone_number);

        // ── COUCHE 7 : Burst protection ───────────────────────────────────────
        if (!$this->checkBurstProtection($conversation->phone_number)) {
            Log::channel('whatsapp')->info('[MSG] Burst protection — queuing with dynamic delay', [
                'phone' => $this->maskPhone($conversation->phone_number),
            ]);
            $delay = $this->burstDelay($conversation->phone_number);
            SendWhatsAppMessageJob::dispatch($conversation, $message)
                ->delay(now()->addSeconds($delay))
                ->onQueue('whatsapp');
            return true;
        }

        // ── COUCHE 8 : Validation longueur (4 096 car.) ───────────────────────
        if (strlen($message) > 4096) {
            Log::channel('whatsapp')->warning('[MSG] Message too long — truncated', [
                'phone'    => $this->maskPhone($conversation->phone_number),
                'original' => strlen($message),
            ]);
            // Tronquer proprement plutôt que rejeter silencieusement
            $message = mb_substr($message, 0, 4090) . ' [...]';
        }

        return $this->sendMessageDirect($conversation, $message);
    }

    // =========================================================================
    // ENVOI DIRECT VIA CLOUD API
    // =========================================================================

    /**
     * Appel HTTP vers l'API Graph Meta.
     *
     * Payload minimal (message texte) :
     * {
     *   "messaging_product": "whatsapp",
     *   "recipient_type":    "individual",
     *   "to":                "22997123456",
     *   "type":              "text",
     *   "text": { "preview_url": false, "body": "..." }
     * }
     *
     * Réponse succès : { "messages": [{ "id": "wamid.HBgL..." }] }
     */
    public function sendMessageDirect(WhatsAppConversation $conversation, string $message): bool
    {
        // Bloquer si Meta nous a rate-limités
        if (Cache::has('whatsapp_meta_rate_limit')) {
            Log::channel('whatsapp')->warning('[MSG] Meta rate limit cooldown active — message queued', [
                'phone' => $this->maskPhone($conversation->phone_number),
            ]);
            SendWhatsAppMessageJob::dispatch($conversation, $message)
                ->delay(now()->addSeconds(60))
                ->onQueue('whatsapp');
            return true;
        }

        $url = $this->buildApiUrl('/messages');
        $to  = $this->formatPhoneNumber($conversation->phone_number);

        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(15)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'recipient_type'    => 'individual',
                    'to'                => $to,
                    'type'              => 'text',
                    'text'              => [
                        'preview_url' => false,
                        'body'        => $message,
                    ],
                ]);

            if ($response->successful()) {
                $messageId = $response->json('messages.0.id');

                WhatsAppMessage::create([
                    'conversation_id' => $conversation->id,
                    'direction'       => 'outbound',
                    'message'         => $message,
                    'message_id'      => $messageId,
                    'delivered'       => true,
                    'sent_at'         => now(),
                ]);

                $this->incrementCounters($conversation->phone_number);

                Log::channel('whatsapp')->info('[MSG] Sent via Cloud API', [
                    'phone'      => $this->maskPhone($conversation->phone_number),
                    'message_id' => $messageId,
                    'length'     => strlen($message),
                ]);

                return true;
            }

            // ── Gestion des erreurs Meta ──────────────────────────────────────
            $errorData = $response->json();
            $errorCode = $errorData['error']['code'] ?? null;

            Log::channel('whatsapp')->error('[MSG] Cloud API error', [
                'phone'       => $this->maskPhone($conversation->phone_number),
                'http_status' => $response->status(),
                'error_code'  => $errorCode,
                'response'    => $errorData,
            ]);

            /*
             * 130429 / 131056 : Rate limit Meta côté serveur.
             * On pose un flag de cooldown 60 s ; le Job retentera via backoff.
             */
            if (in_array($errorCode, [130429, 131056])) {
                Log::channel('whatsapp')->critical('[MSG] Meta rate limit — cooldown 60 s', [
                    'error_code' => $errorCode,
                ]);
                Cache::put('whatsapp_meta_rate_limit', true, 60);
            }

            /*
             * 131047 : fenêtre 24 h expirée.
             * 131026 : numéro non WhatsApp.
             * Ces erreurs sont définitives → inutile de réessayer.
             */
            if (in_array($errorCode, [131047, 131026])) {
                Log::channel('whatsapp')->warning('[MSG] Unrecoverable error — no retry', [
                    'error_code' => $errorCode,
                    'phone'      => $this->maskPhone($conversation->phone_number),
                ]);
            }

            return false;

        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('[MSG] Exception during Cloud API call', [
                'phone' => $this->maskPhone($conversation->phone_number),
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    // =========================================================================
    // MESSAGES INTERACTIFS
    // =========================================================================

    /**
     * Message avec boutons de réponse rapide (max 3 boutons, 20 car./bouton).
     *
     * @param array $buttons [['id' => 'btn_1', 'title' => 'Oui'], ...]
     */
    public function sendButtonMessage(
        WhatsAppConversation $conversation,
        string $bodyText,
        array $buttons,
        ?string $headerText = null,
        ?string $footerText = null
    ): bool {
        $buttons = array_slice($buttons, 0, 3);

        $interactive = [
            'type' => 'button',
            'body' => ['text' => $bodyText],
            'action' => [
                'buttons' => array_map(fn($btn) => [
                    'type'  => 'reply',
                    'reply' => [
                        'id'    => (string) $btn['id'],
                        'title' => mb_substr($btn['title'], 0, 20),
                    ],
                ], $buttons),
            ],
        ];

        if ($headerText) {
            $interactive['header'] = ['type' => 'text', 'text' => $headerText];
        }
        if ($footerText) {
            $interactive['footer'] = ['text' => $footerText];
        }

        return $this->sendInteractiveMessage($conversation, $interactive, $bodyText);
    }

    /**
     * Message avec liste de choix (max 10 items).
     *
     * @param array $sections [['title' => 'Section', 'rows' => [['id', 'title', 'description'], ...]], ...]
     */
    public function sendListMessage(
        WhatsAppConversation $conversation,
        string $bodyText,
        string $buttonLabel,
        array $sections,
        ?string $headerText = null,
        ?string $footerText = null
    ): bool {
        $interactive = [
            'type' => 'list',
            'body' => ['text' => $bodyText],
            'action' => [
                'button'   => mb_substr($buttonLabel, 0, 20),
                'sections' => $sections,
            ],
        ];

        if ($headerText) {
            $interactive['header'] = ['type' => 'text', 'text' => $headerText];
        }
        if ($footerText) {
            $interactive['footer'] = ['text' => $footerText];
        }

        return $this->sendInteractiveMessage($conversation, $interactive, $bodyText . ' [liste]');
    }

    private function sendInteractiveMessage(
        WhatsAppConversation $conversation,
        array $interactive,
        string $logLabel
    ): bool {
        $url = $this->buildApiUrl('/messages');
        $to  = $this->formatPhoneNumber($conversation->phone_number);

        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(15)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'recipient_type'    => 'individual',
                    'to'                => $to,
                    'type'              => 'interactive',
                    'interactive'       => $interactive,
                ]);

            if ($response->successful()) {
                $messageId = $response->json('messages.0.id');

                WhatsAppMessage::create([
                    'conversation_id' => $conversation->id,
                    'direction'       => 'outbound',
                    'message'         => $logLabel,
                    'message_id'      => $messageId,
                    'delivered'       => true,
                    'sent_at'         => now(),
                ]);

                $this->incrementCounters($conversation->phone_number);

                Log::channel('whatsapp')->info('[MSG] Interactive sent', [
                    'phone'      => $this->maskPhone($conversation->phone_number),
                    'message_id' => $messageId,
                    'type'       => $interactive['type'],
                ]);

                return true;
            }

            Log::channel('whatsapp')->error('[MSG] Interactive failed', [
                'phone'    => $this->maskPhone($conversation->phone_number),
                'status'   => $response->status(),
                'response' => $response->json(),
            ]);

            return false;

        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('[MSG] Exception sending interactive', [
                'phone' => $this->maskPhone($conversation->phone_number),
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    // =========================================================================
    // MARQUER COMME LU (read receipt → coches bleues)
    // =========================================================================

    public function markAsRead(string $messageId): bool
    {
        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(10)
                ->post($this->buildApiUrl('/messages'), [
                    'messaging_product' => 'whatsapp',
                    'status'            => 'read',
                    'message_id'        => $messageId,
                ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('[MSG] markAsRead failed', [
                'message_id' => $messageId,
                'error'      => $e->getMessage(),
            ]);
            return false;
        }
    }

    // =========================================================================
    // MESSAGE SYSTÈME (bypass protections — usage interne uniquement)
    // =========================================================================

    /**
     * Envoi direct sans aucune protection ni délai.
     * Réservé aux notifications système (limite atteinte, cooldown…).
     * Visibilité public pour permettre son appel depuis les Jobs si besoin.
     */
    public function sendSystemMessage(string $phoneNumber, string $message): void
    {
        try {
            Http::withToken($this->accessToken)
                ->timeout(10)
                ->post($this->buildApiUrl('/messages'), [
                    'messaging_product' => 'whatsapp',
                    'recipient_type'    => 'individual',
                    'to'                => $this->formatPhoneNumber($phoneNumber),
                    'type'              => 'text',
                    'text'              => ['preview_url' => false, 'body' => $message],
                ]);
        } catch (\Exception $e) {
            Log::channel('whatsapp')->error('[MSG] System message failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }

    // =========================================================================
    // PROTECTIONS ANTI-BANNISSEMENT
    // =========================================================================

    private function checkDailyLimit(): bool
    {
        $count = Cache::get('whatsapp_daily_count:' . now()->format('Y-m-d'), 0);
        $max   = config('whatsapp.max_messages_per_day', 500);

        if ($count >= $max) {
            Log::channel('whatsapp')->critical('[LIMIT] Daily limit reached', [
                'count' => $count, 'max' => $max,
            ]);
            return false;
        }
        return true;
    }

    private function checkHourlyLimit(): bool
    {
        $count = Cache::get('whatsapp_hourly_count:' . now()->format('Y-m-d-H'), 0);
        $max   = config('whatsapp.max_messages_per_hour', 40);
        return $count < $max;
    }

    private function secondsUntilNextHour(): int
    {
        return (int) now()->copy()->addHour()->startOfHour()->diffInSeconds(now());
    }

    /**
     * Délai humain plafonné à 6 secondes.
     * Formule : (lecture + réflexion) × multiplicateur heure de pointe.
     *
     * On supprime le multiplicateur nuit (inutile : le client attend déjà
     * que la nuit passe, pas besoin d'allonger davantage le délai).
     */
    private function applyHumanDelay(string $phoneNumber, string $message): void
    {
        // Éviter un double délai sur les messages consécutifs rapides
        // (ex : welcome message + menu envoyés l'un après l'autre)
        $skipKey = "human_delay_skip:{$phoneNumber}";
        if (Cache::has($skipKey)) {
            return;
        }

        $words      = str_word_count(strip_tags($message));
        $readMs     = $words * 200;                     // ~200 ms / mot
        $thinkMs    = random_int(1500, 3500);           // 1.5 s à 3.5 s de réflexion
        $peakFactor = $this->peakHourFactor();
        $totalMs    = min(($readMs + $thinkMs) * $peakFactor, 6000); // Plafond strict : 6 s

        Log::channel('whatsapp')->debug('[DELAY] Human delay applied', [
            'phone'       => $this->maskPhone($phoneNumber),
            'delay_ms'    => round($totalMs),
            'peak_factor' => $peakFactor,
        ]);

        if ($totalMs > 0) {
            usleep((int) ($totalMs * 1000));
        }

        // Marquer "délai appliqué" pour 5 s — le prochain message immédiat
        // dans la même séquence conversationnelle ne ré-attendra pas.
        Cache::put($skipKey, true, 5);
    }

    private function peakHourFactor(): float
    {
        if (!config('whatsapp.peak_hours_enabled', true)) {
            return 1.0;
        }
        $hour  = now()->hour;
        $start = config('whatsapp.peak_hours_start', 12);
        $end   = config('whatsapp.peak_hours_end', 14);
        return ($hour >= $start && $hour < $end)
            ? (float) config('whatsapp.peak_hours_multiplier', 1.3)
            : 1.0;
    }

    /**
     * Rate limit : impose un intervalle minimum aléatoire entre deux messages
     * vers le même numéro. Plafonné à 5 s d'attente effective.
     */
    private function enforceRateLimit(string $phoneNumber): void
    {
        if (!config('whatsapp.rate_limiting.enabled', true)) {
            return;
        }

        $cacheKey = "whatsapp_rate_limit:{$phoneNumber}";
        $minDelay = config('whatsapp.rate_limiting.min_delay_between_messages', 3000); // ms
        $maxDelay = config('whatsapp.rate_limiting.max_delay_between_messages', 5000); // ms
        $target   = random_int($minDelay, $maxDelay);
        $lastSent = Cache::get($cacheKey);

        if ($lastSent) {
            $elapsed = (int) ((microtime(true) - $lastSent) * 1000);
            $wait    = min($target - $elapsed, 5000); // Jamais plus de 5 s

            if ($wait > 0) {
                usleep($wait * 1000);
                Log::channel('whatsapp')->debug('[RATE] Rate limit wait', [
                    'phone'   => $this->maskPhone($phoneNumber),
                    'wait_ms' => $wait,
                ]);
            }
        }

        Cache::put($cacheKey, microtime(true), 120);
    }

    /**
     * Burst protection : max N messages par minute vers le même numéro.
     * Si dépassé, on diffère via Job (non-bloquant).
     */
    private function checkBurstProtection(string $phoneNumber): bool
    {
        $burstKey    = "whatsapp_burst:{$phoneNumber}";
        $cooldownKey = "whatsapp_burst_cooldown:{$phoneNumber}";
        $max         = config('whatsapp.rate_limiting.max_messages_per_minute', 4);
        $count       = Cache::get($burstKey, 0);

        if ($count >= $max) {
            // Message de courtoisie envoyé une seule fois par cooldown
            if (!Cache::has($cooldownKey)) {
                Cache::put($cooldownKey, true, 60);
                $this->sendSystemMessage(
                    $phoneNumber,
                    "⏳ Je prépare votre réponse, encore quelques instants... 🙂"
                );
            }
            return false;
        }
        return true;
    }

    private function burstDelay(string $phoneNumber): int
    {
        // Délai adaptatif : 20 s de base + 10 s par message en surplus (max 90 s)
        $count = Cache::get("whatsapp_burst:{$phoneNumber}", 1);
        return min(90, 20 + (max(0, $count - 4) * 10));
    }

    // =========================================================================
    // COMPTEURS (journalier + horaire + burst/minute)
    // =========================================================================

    private function incrementCounters(string $phoneNumber): void
    {
        // Burst (par minute, par numéro)
        $burstKey = "whatsapp_burst:{$phoneNumber}";
        Cache::add($burstKey, 0, 60);
        Cache::increment($burstKey);

        // Horaire (global)
        $hourKey = 'whatsapp_hourly_count:' . now()->format('Y-m-d-H');
        Cache::add($hourKey, 0, 3600);
        Cache::increment($hourKey);

        // Journalier (global)
        $dayKey = 'whatsapp_daily_count:' . now()->format('Y-m-d');
        Cache::add($dayKey, 0, 86400);
        Cache::increment($dayKey);
    }

    // =========================================================================
    // UTILITAIRES
    // =========================================================================

    private function buildApiUrl(string $endpoint): string
    {
        return rtrim($this->baseUrl, '/')
            . '/' . $this->version
            . '/' . $this->phoneNumberId
            . $endpoint;
    }

    /**
     * Normalise le numéro en E.164 sans "+" (format attendu par Meta).
     * "00229 97 12 34 56" → "22997123456"
     * "97123456"          → "22997123456"  (Bénin, 8 chiffres)
     */
    private function formatPhoneNumber(string $phoneNumber): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);

        if (str_starts_with($cleaned, '00')) {
            $cleaned = substr($cleaned, 2);
        }

        if (strlen($cleaned) === 8) {
            $cleaned = '229' . $cleaned;
        }

        return $cleaned;
    }

    private function maskPhone(string $phone): string
    {
        return '****' . substr($phone, -4);
    }

    // =========================================================================
    // MONITORING
    // =========================================================================

    public function checkServiceHealth(): array
    {
        $dayKey  = 'whatsapp_daily_count:'  . now()->format('Y-m-d');
        $hourKey = 'whatsapp_hourly_count:' . now()->format('Y-m-d-H');

        return [
            'status'             => 'healthy',
            'provider'           => 'WhatsApp Cloud API (Meta)',
            'api_version'        => $this->version,
            'phone_number_id'    => $this->phoneNumberId,
            'timestamp'          => now()->toIso8601String(),
            'messages_today'     => Cache::get($dayKey, 0),
            'messages_this_hour' => Cache::get($hourKey, 0),
            'daily_limit'        => config('whatsapp.max_messages_per_day', 500),
            'hourly_limit'       => config('whatsapp.max_messages_per_hour', 40),
            'meta_rate_limited'  => Cache::has('whatsapp_meta_rate_limit'),
        ];
    }
}
