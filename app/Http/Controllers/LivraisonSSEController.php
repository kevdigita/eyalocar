<?php

namespace App\Http\Controllers;

use App\Models\Livraison;
use App\Models\LivreurPosition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Contrôleur SSE (Server-Sent Events) pour le suivi en temps réel.
 *
 * SSE vs Polling :
 * ─ Polling : le client ouvre une connexion HTTP toutes les N secondes → N×(coût HTTP + requête DB)
 * ─ SSE     : une seule connexion HTTP persistante, le serveur envoie uniquement quand il y a du nouveau
 *
 * Charge serveur réduite de ~90% pour un canal actif.
 * Compatible avec tous les navigateurs modernes sans WebSocket ni lib externe.
 */
class LivraisonSSEController extends Controller
{
    /**
     * Stream SSE — position du livreur pour un client ou l'admin.
     *
     * Le client se connecte une seule fois via :
     *   const es = new EventSource('/livraisons/{id}/stream');
     *
     * Le serveur envoie un événement uniquement quand la position change.
     * Si rien ne change pendant MAX_IDLE secondes, il envoie un heartbeat
     * pour maintenir la connexion vivante.
     */
    public function stream(Request $request, Livraison $livraison): StreamedResponse
    {
        // Vérification d'accès
        $user      = Auth::user();
        $isAdmin   = in_array($user->role, ['admin', 'logistique']);
        $isOwner   = $livraison->client_id === $user->id;
        $livreur   = \App\Models\Livreur::where('user_id', $user->id)->first();
        $isLivreur = $livreur && $livraison->livreur_id === $livreur->id;

        if (!$isAdmin && !$isOwner && !$isLivreur) {
            abort(403);
        }

        // La livraison est-elle active ?
        if (!in_array($livraison->status, ['assigned', 'accepted', 'picked_up'])) {
            return $this->streamFinalState($livraison);
        }

        // Récupérer les données AVANT d'ouvrir le stream
        // (les relations Eloquent ne fonctionnent pas bien dans un closure streamé)
        $livraisonId    = $livraison->id;
        $livraisonStatus = $livraison->status;
        $livreurNom     = $livraison->livreur?->user->firstname . ' ' . $livraison->livreur?->user->lastname;
        $livreurPhone   = $livraison->livreur?->phone_number;
        $livreurVehicle = $livraison->livreur?->vehicle_type_label;

        return new StreamedResponse(function () use (
            $livraisonId,
            $livraisonStatus,
            $livreurNom,
            $livreurPhone,
            $livreurVehicle
        ) {
            // ── Désactiver le timeout PHP ────────────────────────────────────
            // OBLIGATOIRE pour les connexions longues SSE.
            // set_time_limit(0) = pas de limite pour CE script uniquement.
            set_time_limit(0);
            ignore_user_abort(true); // Continuer même si le client coupe

            // ── Désactiver tout buffering PHP/OB ────────────────────────────
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            // Désactiver le buffering implicite de PHP
            @ini_set('output_buffering', 'off');
            @ini_set('zlib.output_compression', 'off');
            @ini_set('implicit_flush', '1');

            // ── Headers SSE ─────────────────────────────────────────────────
            header('Content-Type: text/event-stream; charset=utf-8');
            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('Pragma: no-cache');
            header('X-Accel-Buffering: no'); // Nginx : désactive le proxy buffering
            header('Connection: keep-alive');

            // Premier flush pour confirmer la connexion
            echo ": connected\n\n";
            flush();

            // ── Paramètres du stream ─────────────────────────────────────────
            $lastPositionId = 0;
            $lastStatus     = $livraisonStatus;
            $lastSentAt     = time();
            $startTime      = time();
            $lastRecordedAt = now()->subMinutes(10); // au début
            // Durée maximale du stream = 4 min 50s
            // Le client EventSource se reconnecte automatiquement après fermeture
            $maxSeconds     = 290;
            $checkEvery     = 5;    // Vérifier la DB toutes les 5s
            $heartbeatEvery = 15;   // Heartbeat toutes les 15s (évite les déconnexions proxy)

            while (true) {

                // ── Timeout : fermer proprement, le client se reconnecte ─────
                if ((time() - $startTime) >= $maxSeconds) {
                    echo "event: close\n";
                    echo 'data: ' . json_encode(['reason' => 'timeout']) . "\n\n";
                    flush();
                    break;
                }

                // ── Connexion client coupée ──────────────────────────────────
                if (connection_aborted()) {
                    break;
                }

                // ── 1. Nouvelle position GPS ? ───────────────────────────────
                $newPosition = LivreurPosition::where('livraison_id', $livraisonId)
                    ->where('recorded_at', '>', $lastRecordedAt)
                    ->orderBy('recorded_at', 'desc')
                    ->first();

                $hasNewPos = $newPosition !== null;

                if ($hasNewPos) {
                    $lastRecordedAt = $newPosition->recorded_at;
                }        // ── 2. Changement de statut ? ────────────────────────────────
             $freshStatus = Livraison::where('id', $livraisonId)->value('status');

                $hasNewStatus = $freshStatus !== $lastStatus;

                if ($hasNewPos || $hasNewStatus) {
                    $payload = [
                        'status' => $freshStatus,
                        'times'  => $this->getStatusTimes($livraisonId),
                    ];

                    if ($hasNewPos) {
                        $payload['position'] = [
                            'lat'         => (float) $newPosition->latitude,
                            'lng'         => (float) $newPosition->longitude,
                            'recorded_at' => $newPosition->recorded_at->toISOString(),
                        ];
                        $lastPositionId = $newPosition->id;

                        if ($livreurNom) {
                            $payload['livreur'] = [
                                'nom'          => $livreurNom,
                                'phone'        => $livreurPhone,
                                'vehicle_type' => $livreurVehicle,
                            ];
                        }
                    }

                    echo "event: update\n";
                    echo 'data: ' . json_encode($payload) . "\n\n";
                    flush();

                    $lastStatus = $freshStatus;
                    $lastSentAt = time();

                    // Livraison terminée → fermer le stream
                    if (in_array($freshStatus, ['delivered', 'cancelled'])) {
                        echo "event: close\n";
                        echo 'data: ' . json_encode(['reason' => 'done', 'status' => $freshStatus]) . "\n\n";
                        flush();
                        break;
                    }
                } else {
                    // ── Heartbeat si rien de nouveau ────────────────────────
                    if ((time() - $lastSentAt) >= $heartbeatEvery) {
                        echo "event: heartbeat\n";
                        echo 'data: ' . json_encode(['ts' => time()]) . "\n\n";
                        flush();
                        $lastSentAt = time();
                    }
                }

                // Libérer la connexion DB le temps du sleep pour ne pas la garder ouverte
                \Illuminate\Support\Facades\DB::disconnect();

                // Pause avant la prochaine vérification
                sleep($checkEvery);

                // Reconnecter la DB pour la prochaine itération
                \Illuminate\Support\Facades\DB::reconnect();
            }
        }); // ← fin du StreamedResponse::stream()
    }   // ← fin de la méthode stream()

    /**
     * Stream SSE — le livreur reçoit ses nouvelles assignations en temps réel
     */
    public function streamLivreur(Request $request): StreamedResponse
    {
        $livreur = \App\Models\Livreur::where('user_id', Auth::id())->firstOrFail();
        $livreurId       = $livreur->id;
        $lastLivraisonId = Livraison::where('livreur_id', $livreurId)->max('id') ?? 0;

        return new StreamedResponse(function () use ($livreurId, $lastLivraisonId) {
            set_time_limit(0);
            ignore_user_abort(true);

            while (ob_get_level() > 0) ob_end_clean();
            @ini_set('output_buffering', 'off');
            @ini_set('zlib.output_compression', 'off');

            header('Content-Type: text/event-stream; charset=utf-8');
            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('X-Accel-Buffering: no');
            header('Connection: keep-alive');

            echo ": connected\n\n";
            flush();

            $startTime  = time();
            $lastSentAt = time();
            $maxSeconds = 290;
            $checkEvery = 5;

            while (true) {
                if ((time() - $startTime) >= $maxSeconds || connection_aborted()) break;

                $newLiv = Livraison::where('livreur_id', $livreurId)
                    ->where('id', '>', $lastLivraisonId)
                    ->where('status', 'assigned')
                    ->with('client')
                    ->latest()
                    ->first();

                if ($newLiv) {
                    echo "event: new_assignment\n";
                    echo 'data: ' . json_encode([
                        'id'        => $newLiv->id,
                        'reference' => $newLiv->reference,
                        'depart'    => $newLiv->depart_resume,
                        'arrivee'   => $newLiv->arrivee_resume,
                        'montant'   => $newLiv->montant_total,
                        'url'       => route('livreur.livraisons.index'),
                    ]) . "\n\n";
                    flush();
                    $lastLivraisonId = $newLiv->id;
                    $lastSentAt = time();
                } elseif ((time() - $lastSentAt) >= 20) {
                    echo "event: heartbeat\n";
                    echo 'data: ' . json_encode(['ts' => time()]) . "\n\n";
                    flush();
                    $lastSentAt = time();
                }

                \Illuminate\Support\Facades\DB::disconnect();
                sleep($checkEvery);
                \Illuminate\Support\Facades\DB::reconnect();
            }

            echo "event: close\n";
            echo 'data: ' . json_encode(['reason' => 'timeout']) . "\n\n";
            flush();
        });
    }

    /**
     * Envoie un événement SSE formaté
     */
    private function sendEvent(string $event, array $data): void
    {
        echo "event: {$event}\n";
        echo 'data: ' . json_encode($data) . "\n\n";
    }

    /**
     * Stream immédiat pour une livraison terminée / annulée (ferme aussitôt)
     */
    private function streamFinalState(Livraison $livraison): StreamedResponse
    {
        $status = $livraison->status;
        $times  = $this->getStatusTimes($livraison->id);

        return new StreamedResponse(function () use ($status, $times) {
            while (ob_get_level() > 0) ob_end_clean();
            header('Content-Type: text/event-stream; charset=utf-8');
            header('Cache-Control: no-cache, no-store, must-revalidate');
            header('X-Accel-Buffering: no');

            echo "event: update\n";
            echo 'data: ' . json_encode(['status' => $status, 'times' => $times]) . "\n\n";
            echo "event: close\n";
            echo 'data: ' . json_encode(['reason' => 'done', 'status' => $status]) . "\n\n";
            flush();
        });
    }

    /**
     * Retourne les horodatages de chaque étape de la livraison
     */
    private function getStatusTimes(int $livraisonId): array
    {
        $liv = Livraison::select(
            'assigned_at',
            'accepted_at',
            'picked_up_at',
            'delivered_at',
            'cancelled_at'
        )->find($livraisonId);

        return [
            'assigned'  => $liv->assigned_at?->toISOString(),
            'accepted'  => $liv->accepted_at?->toISOString(),
            'picked_up' => $liv->picked_up_at?->toISOString(),
            'delivered' => $liv->delivered_at?->toISOString(),
            'cancelled' => $liv->cancelled_at?->toISOString(),
        ];
    }
}
