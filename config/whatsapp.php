<?php

/**
 * config/whatsapp.php
 * Configuration WhatsApp Cloud API (Meta)
 *
 * Toutes les valeurs sont surchargeables via .env
 */

return [

    // =========================================================================
    // CREDENTIALS API META
    // =========================================================================
    'waba_id' => env('WHATSAPP_WABA_ID'),
    // Token d'accès permanent généré dans Meta for Developers
    'access_token'     => env('WHATSAPP_ACCESS_TOKEN'),

    // Phone Number ID (dans Meta for Developers → App → WhatsApp → API Setup)
    'phone_number_id'  => env('WHATSAPP_PHONE_NUMBER_ID'),

    // Token de vérification webhook (inventé par vous, configuré dans Meta)
    'webhook_verify_token' => env('WHATSAPP_WEBHOOK_VERIFY_TOKEN'),

    // Version de l'API Graph
    'api_version'      => env('WHATSAPP_API_VERSION', 'v22.0'),

    // URL de base (ne pas modifier)
    'base_url'         => 'https://graph.facebook.com',

    // =========================================================================
    // LIMITES D'ENVOI (ANTI-BANNISSEMENT)
    // =========================================================================

    // Nombre maximum de messages par jour (toutes conversations)
    'max_messages_per_day'  => env('WHATSAPP_MAX_MESSAGES_DAY', 500),

    // Nombre maximum de messages par heure
    'max_messages_per_hour' => env('WHATSAPP_MAX_MESSAGES_HOUR', 40),

    // =========================================================================
    // DÉLAIS HUMAINS (ANTI-BANNISSEMENT)
    // =========================================================================

    // Temps de lecture simulé (ms par mot)
    'reading_time_per_word' => env('WHATSAPP_READING_TIME_MS', 250),

    // Temps de réflexion min / max (ms)
    'thinking_time_min' => env('WHATSAPP_THINKING_MIN_MS', 2000),
    'thinking_time_max' => env('WHATSAPP_THINKING_MAX_MS', 5000),

    // Variation naturelle min / max (ms) — peut être négatif
    'natural_variation_min' => env('WHATSAPP_VARIATION_MIN_MS', -500),
    'natural_variation_max' => env('WHATSAPP_VARIATION_MAX_MS', 1000),

    // =========================================================================
    // HEURES DE POINTE
    // =========================================================================

    'peak_hours_enabled'    => env('WHATSAPP_PEAK_HOURS', true),
    'peak_hours_start'      => env('WHATSAPP_PEAK_START', 12),   // heure (0-23)
    'peak_hours_end'        => env('WHATSAPP_PEAK_END', 14),
    'peak_hours_multiplier' => env('WHATSAPP_PEAK_MULTIPLIER', 1.5),

    // =========================================================================
    // MODE NUIT
    // =========================================================================

    'night_mode_enabled' => env('WHATSAPP_NIGHT_MODE', true),
    'night_start'        => env('WHATSAPP_NIGHT_START', 22),  // heure (0-23)
    'night_end'          => env('WHATSAPP_NIGHT_END', 7),
    'night_multiplier'   => env('WHATSAPP_NIGHT_MULTIPLIER', 2.0),

    // =========================================================================
    // RATE LIMITING PAR NUMÉRO
    // =========================================================================

    'rate_limiting' => [
        'enabled'                        => env('WHATSAPP_RATE_LIMIT', true),
        'min_delay_between_messages'     => env('WHATSAPP_RATE_MIN_MS', 4000),   // ms
        'max_delay_between_messages'     => env('WHATSAPP_RATE_MAX_MS', 7000),   // ms
        'max_messages_per_minute'        => env('WHATSAPP_BURST_MAX', 3),
    ],

    // Durée du cooldown burst (secondes)
    'burst_cooldown' => env('WHATSAPP_BURST_COOLDOWN', 90),

    // =========================================================================
    // PAUSES OBLIGATOIRES
    // =========================================================================

    // Pause forcée toutes les N messages globaux
    'pause_after_messages' => env('WHATSAPP_PAUSE_AFTER', 15),

    // Durée de la pause (secondes)
    'pause_duration' => env('WHATSAPP_PAUSE_DURATION', 300),

    // Nombre max de messages consécutifs par numéro avant pause forcée
    'max_consecutive_messages' => env('WHATSAPP_MAX_CONSECUTIVE', 3),

];
