<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ValidateUltramsgWebhook
{
    /**
     * Liste des IPs autorisées (IPs d'Ultramsg)
     * À mettre à jour selon la documentation officielle Ultramsg
     */
    private array $allowedIPs = [
        '159.89.180.73',
        '134.209.177.69',
        '165.227.160.219',
        // Ajoutez les IPs officielles d'Ultramsg ici
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip validation en environnement local
        if (app()->environment('local')) {
            return $next($request);
        }

        // Validation par IP
        if ($this->shouldValidateIP()) {
            if (!$this->isValidIP($request->ip())) {
                Log::warning('Webhook from unauthorized IP', [
                    'ip' => $request->ip(),
                    'allowed_ips' => $this->allowedIPs,
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized IP'
                ], 403);
            }
        }

        // Validation par User-Agent (optionnel)
        if ($this->shouldValidateUserAgent()) {
            $userAgent = $request->header('User-Agent');

            if (!str_contains(strtolower($userAgent ?? ''), 'ultramsg')) {
                Log::warning('Webhook with invalid User-Agent', [
                    'user_agent' => $userAgent,
                    'ip' => $request->ip(),
                ]);
            }
        }

        return $next($request);
    }

    /**
     * Vérifie si l'IP est autorisée
     */
    private function isValidIP(string $ip): bool
    {
        return in_array($ip, $this->allowedIPs);
    }

    /**
     * Détermine si on doit valider l'IP
     */
    private function shouldValidateIP(): bool
    {
        return config('ultramsg.security.validate_ip', false);
    }

    /**
     * Détermine si on doit valider le User-Agent
     */
    private function shouldValidateUserAgent(): bool
    {
        return config('ultramsg.security.validate_user_agent', false);
    }
}
