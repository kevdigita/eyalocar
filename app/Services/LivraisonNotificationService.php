<?php

namespace App\Services;

use App\Models\Livraison;
use App\Models\Livreur;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

/**
 * Service de notifications pour le système de livraison.
 * Envoie des emails aux clients et livreurs à chaque changement de statut.
 * Peut être étendu pour intégrer SMS, WhatsApp, ou notifications push.
 */
class LivraisonNotificationService
{
    /**
     * Notifie le client que sa livraison a été créée
     */
    public function notifyLivraisonCreee(Livraison $livraison): void
    {
        try {
            $client = $livraison->client;
            Mail::send([], [], function ($mail) use ($livraison, $client) {
                $mail->to($client->email, $client->firstname . ' ' . $client->lastname)
                     ->subject('[EYALOCAR] Livraison créée — ' . $livraison->reference)
                     ->html($this->buildEmailHtml(
                         title: '📦 Votre livraison est enregistrée !',
                         body:  "
                            <p>Bonjour <strong>{$client->firstname}</strong>,</p>
                            <p>Votre demande de livraison <strong>{$livraison->reference}</strong> a bien été reçue.</p>
                            <table style='width:100%;border-collapse:collapse;margin:16px 0;'>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>De</strong></td><td style='padding:8px;'>{$livraison->depart_resume}</td></tr>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>À</strong></td><td style='padding:8px;'>{$livraison->arrivee_resume}</td></tr>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>Véhicule</strong></td><td style='padding:8px;'>{$livraison->vehicle_type}</td></tr>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>Montant</strong></td><td style='padding:8px;font-weight:bold;color:#114912;'>".number_format($livraison->montant_total,0,',',' ')." XOF</td></tr>
                            </table>
                            <p>Un livreur vous sera assigné très prochainement.</p>
                         ",
                     ));
            });
        } catch (\Exception $e) {
            Log::error('LivraisonNotif::creee — ' . $e->getMessage());
        }
    }

    /**
     * Notifie le livreur qu'une livraison lui est assignée
     */
    public function notifyLivreurAssigne(Livraison $livraison): void
    {
        if (!$livraison->livreur) return;

        try {
            $livreur = $livraison->livreur;
            $user    = $livreur->user;
            Mail::send([], [], function ($mail) use ($livraison, $livreur, $user) {
                $mail->to($user->email, $user->firstname . ' ' . $user->lastname)
                     ->subject('[EYALOCAR] Nouvelle livraison assignée — ' . $livraison->reference)
                     ->html($this->buildEmailHtml(
                         title: '🚚 Nouvelle livraison pour vous !',
                         body:  "
                            <p>Bonjour <strong>{$user->firstname}</strong>,</p>
                            <p>Une livraison vous a été assignée. Connectez-vous pour l'accepter.</p>
                            <table style='width:100%;border-collapse:collapse;margin:16px 0;'>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>Référence</strong></td><td style='padding:8px;'>{$livraison->reference}</td></tr>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>Départ</strong></td><td style='padding:8px;'>{$livraison->depart_resume}</td></tr>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>Arrivée</strong></td><td style='padding:8px;'>{$livraison->arrivee_resume}</td></tr>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>Distance</strong></td><td style='padding:8px;'>".number_format($livraison->distance_km,1)." km</td></tr>
                                <tr><td style='padding:8px;background:#f8f9fa;'><strong>Montant</strong></td><td style='padding:8px;font-weight:bold;color:#114912;'>".number_format($livraison->montant_total,0,',',' ')." XOF</td></tr>
                            </table>
                            <p><a href='".route('livreur.livraisons.index')."' style='background:#114912;color:white;padding:12px 24px;border-radius:25px;text-decoration:none;font-weight:600;'>Voir la livraison</a></p>
                         ",
                     ));
            });
        } catch (\Exception $e) {
            Log::error('LivraisonNotif::assigne — ' . $e->getMessage());
        }
    }

    /**
     * Notifie le client que son livreur est en route
     */
    public function notifyLivreurEnRoute(Livraison $livraison): void
    {
        try {
            $client  = $livraison->client;
            $livreur = $livraison->livreur;
            Mail::send([], [], function ($mail) use ($livraison, $client, $livreur) {
                $mail->to($client->email, $client->firstname . ' ' . $client->lastname)
                     ->subject('[EYALOCAR] Votre livreur est en route — ' . $livraison->reference)
                     ->html($this->buildEmailHtml(
                         title: '🛵 Votre livreur est en route !',
                         body:  "
                            <p>Bonjour <strong>{$client->firstname}</strong>,</p>
                            <p>Votre livreur <strong>{$livreur->user->firstname} {$livreur->user->lastname}</strong> est en route pour récupérer votre colis.</p>
                            <p><strong>Contact livreur :</strong> <a href='tel:{$livreur->phone_number}'>{$livreur->phone_number}</a></p>
                            <p><a href='".route('client.livraisons.suivi', $livraison)."' style='background:#114912;color:white;padding:12px 24px;border-radius:25px;text-decoration:none;font-weight:600;'>🗺️ Suivre en temps réel</a></p>
                         ",
                     ));
            });
        } catch (\Exception $e) {
            Log::error('LivraisonNotif::enRoute — ' . $e->getMessage());
        }
    }

    /**
     * Notifie le client que la livraison est effectuée
     */
    public function notifyLivraisonEffectuee(Livraison $livraison): void
    {
        try {
            $client = $livraison->client;
            Mail::send([], [], function ($mail) use ($livraison, $client) {
                $mail->to($client->email, $client->firstname . ' ' . $client->lastname)
                     ->subject('[EYALOCAR] Livraison effectuée ✅ — ' . $livraison->reference)
                     ->html($this->buildEmailHtml(
                         title: '✅ Livraison effectuée avec succès !',
                         body:  "
                            <p>Bonjour <strong>{$client->firstname}</strong>,</p>
                            <p>Votre livraison <strong>{$livraison->reference}</strong> a été effectuée avec succès le <strong>{$livraison->delivered_at?->format('d/m/Y à H:i')}</strong>.</p>
                            <p>Merci de faire confiance à EYALOCAR pour vos livraisons.</p>
                            <p><a href='".route('client.livraisons.index')."' style='background:#114912;color:white;padding:12px 24px;border-radius:25px;text-decoration:none;font-weight:600;'>Voir mes livraisons</a></p>
                         ",
                     ));
            });
        } catch (\Exception $e) {
            Log::error('LivraisonNotif::effectuee — ' . $e->getMessage());
        }
    }

    /**
     * Construit le template HTML d'email avec le style EYALOCAR
     */
    private function buildEmailHtml(string $title, string $body): string
    {
        return "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family:Arial,sans-serif;background:#f8f9fa;margin:0;padding:20px;'>
            <div style='max-width:600px;margin:0 auto;background:white;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);'>
                <div style='background:#114912;padding:24px;text-align:center;'>
                    <h1 style='color:white;margin:0;font-size:28px;font-family:Ubuntu,Arial,sans-serif;'>EYALOCAR</h1>
                    <p style='color:#F9A622;margin:8px 0 0;font-size:13px;'>Service de livraison</p>
                </div>
                <div style='padding:32px;'>
                    <h2 style='color:#114912;margin-bottom:16px;'>{$title}</h2>
                    {$body}
                </div>
                <div style='background:#f8f9fa;padding:16px;text-align:center;'>
                    <p style='color:#6c757d;font-size:12px;margin:0;'>
                        EYALOCAR — Service de livraison au Bénin<br>
                        Cet email a été envoyé automatiquement, merci de ne pas y répondre.
                    </p>
                </div>
            </div>
        </body>
        </html>";
    }
}
