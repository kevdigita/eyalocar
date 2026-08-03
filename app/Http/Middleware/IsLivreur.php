<?php

namespace App\Http\Middleware;

use App\Models\Livreur;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Vérifie que l'utilisateur connecté est bien un livreur enregistré
 * Usage : ->middleware('is_livreur')
 */
class IsLivreur
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $isLivreur = Livreur::where('user_id', Auth::id())
            ->where('status', 'active')
            ->exists();

        if (!$isLivreur) {
            abort(403, 'Accès réservé aux livreurs actifs.');
        }

        return $next($request);
    }
}
