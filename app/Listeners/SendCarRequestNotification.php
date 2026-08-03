<?php

namespace App\Listeners;

use App\Events\NewCarRequestCreated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendCarRequestNotification
{
    public function handle(NewCarRequestCreated $event): void
    {
        $request = $event->request;

        try {
            // Envoyer l'email à l'admin
            Mail::send('emails.car-request-notification', ['request' => $request], function ($message) {
                $message->to(config('mail.admin_email'))
                        ->subject('🚗 Nouvelle demande de véhicule WhatsApp');
            });

            // Marquer comme notifié
            $request->update(['admin_notified_at' => now()]);

            Log::info('Car request notification sent', ['request_id' => $request->id]);

        } catch (\Exception $e) {
            Log::error('Failed to send car request notification', [
                'request_id' => $request->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
