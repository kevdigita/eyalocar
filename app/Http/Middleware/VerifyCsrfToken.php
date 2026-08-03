<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'apiv2/webhook/whatsapp', // Exclure la route du webhook WhatsApp de la vérification CSRF
        'apiv2/webhook/*', // Exclure toutes les routes sous le préfixe webhook de la vérification CSRF
    ];
}
