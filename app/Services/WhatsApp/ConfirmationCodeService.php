<?php

namespace App\Services\WhatsApp;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Service de gestion des codes de confirmation
 * Pour la vérification d'email lors du changement de numéro
 */
class ConfirmationCodeService
{
    /**
     * Durée de validité du code (en minutes)
     */
    private const CODE_EXPIRY = 10;

    /**
     * Longueur du code
     */
    private const CODE_LENGTH = 6;

    /**
     * Générer un code de confirmation numérique
     */
    public function generateCode(): string
    {
        return str_pad((string) random_int(0, 999999), self::CODE_LENGTH, '0', STR_PAD_LEFT);
    }

    /**
     * Stocker le code pour un email donné
     */
    public function storeCode(string $email, string $phoneNumber): string
    {
        $code = $this->generateCode();
        $cacheKey = $this->getCacheKey($email);

        // Stocker le code avec le numéro de téléphone associé
        Cache::put($cacheKey, [
            'code' => $code,
            'phone_number' => $phoneNumber,
            'attempts' => 0,
        ], now()->addMinutes(self::CODE_EXPIRY));

        Log::channel('whatsapp')->info('Confirmation code generated', [
            'email' => $email,
            'phone' => substr($phoneNumber, -4),
        ]);

        return $code;
    }

    /**
     * Vérifier le code saisi par l'utilisateur
     */
    public function verifyCode(string $email, string $enteredCode, string $phoneNumber): array
    {
        $cacheKey = $this->getCacheKey($email);
        $data = Cache::get($cacheKey);

        if (!$data) {
            return [
                'valid' => false,
                'error' => 'expired',
                'message' => 'Le code a expiré. Veuillez recommencer.',
            ];
        }

        // Incrémenter les tentatives
        $data['attempts']++;
        Cache::put($cacheKey, $data, now()->addMinutes(self::CODE_EXPIRY));

        // Limiter à 3 tentatives
        if ($data['attempts'] > 3) {
            Cache::forget($cacheKey);

            Log::channel('whatsapp')->warning('Too many code attempts', [
                'email' => $email,
                'phone' => substr($phoneNumber, -4),
            ]);

            return [
                'valid' => false,
                'error' => 'too_many_attempts',
                'message' => 'Trop de tentatives. Veuillez recommencer.',
            ];
        }

        // Vérifier si le code correspond
        if ($data['code'] !== $enteredCode) {
            Log::channel('whatsapp')->info('Invalid code entered', [
                'email' => $email,
                'phone' => substr($phoneNumber, -4),
                'attempts' => $data['attempts'],
            ]);

            return [
                'valid' => false,
                'error' => 'invalid',
                'message' => sprintf(
                    'Code incorrect. Il vous reste %d tentative(s).',
                    3 - $data['attempts']
                ),
            ];
        }

        // Vérifier si le numéro de téléphone correspond
        if ($data['phone_number'] !== $phoneNumber) {
            return [
                'valid' => false,
                'error' => 'phone_mismatch',
                'message' => 'Erreur de validation. Veuillez recommencer.',
            ];
        }

        // Code valide - supprimer de la cache
        Cache::forget($cacheKey);

        Log::channel('whatsapp')->info('Code verified successfully', [
            'email' => $email,
            'phone' => substr($phoneNumber, -4),
        ]);

        return [
            'valid' => true,
            'error' => null,
            'message' => 'Code vérifié avec succès !',
        ];
    }

    /**
     * Vérifier si un code est en attente pour cet email
     */
    public function hasActivecode(string $email): bool
    {
        return Cache::has($this->getCacheKey($email));
    }

    /**
     * Annuler le code (en cas d'abandon)
     */
    public function cancelCode(string $email): void
    {
        Cache::forget($this->getCacheKey($email));
    }

    /**
     * Obtenir la clé de cache pour un email
     */
    private function getCacheKey(string $email): string
    {
        return 'whatsapp_confirmation_code:' . md5(strtolower($email));
    }
}
