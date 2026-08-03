<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/home';

    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('apiv2')
                ->group(base_path('routes/apiv2.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {

            // 1. Vérification du User-Agent Meta/Facebook
            $userAgent = strtolower($request->userAgent() ?? '');

            $metaUserAgents = [
                'facebookexternalua',
                'facebookbot',
                'meta-externalagent',
                'facebookcatalog',
            ];

            foreach ($metaUserAgents as $agent) {
                if (str_contains($userAgent, $agent)) {
                    Log::channel('daily')->info('[RateLimit] Requête Meta exemptée (User-Agent)', [
                        'ip'         => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'url'        => $request->url(),
                    ]);
                    return Limit::none();
                }
            }

            // 2. Vérification des plages IP Meta/Facebook
            $metaIps = [
                '31.13.24.0/21',
                '31.13.64.0/18',
                '66.220.144.0/20',
                '69.63.176.0/20',
                '69.171.224.0/19',
                '74.119.76.0/22',
                '103.4.96.0/22',
                '129.134.0.0/17',
                '157.240.0.0/17',
                '163.70.128.0/17',
                '185.60.216.0/22',
                '204.15.20.0/22',
            ];

            foreach ($metaIps as $cidr) {
                if ($this->ipInRange($request->ip(), $cidr)) {
                    Log::channel('daily')->info('[RateLimit] Requête Meta exemptée (IP)', [
                        'ip'         => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'url'        => $request->url(),
                        'cidr'       => $cidr,
                    ]);
                    return Limit::none();
                }
            }

            // 3. Limite standard pour toutes les autres requêtes
            return Limit::perMinute(500)->by($request->user()?->id ?: $request->ip());
        });
    }

    /**
     * Vérifie si une IP appartient à une plage CIDR.
     */
    private function ipInRange(string $ip, string $cidr): bool
    {
        // Sécurité : ignorer les IPs invalides (ex: IPv6)
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            return false;
        }

        [$subnet, $bits] = explode('/', $cidr);
        $ipLong     = ip2long($ip);
        $subnetLong = ip2long($subnet);
        $mask       = -1 << (32 - (int)$bits);
        $subnetLong &= $mask;

        return ($ipLong & $mask) === $subnetLong;
    }
}
