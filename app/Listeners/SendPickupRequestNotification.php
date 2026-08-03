<?php

namespace App\Listeners;

use App\Events\NewPickupRequestCreated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendPickupRequestNotification
{
    /**
     * Handle the event.
     */
    public function handle(NewPickupRequestCreated $event): void
    {
        $request = $event->request;

        try {
            // Envoyer l'email à l'admin
            Mail::send('emails.pickup-request-notification', ['request' => $request], function ($message) use ($request) {
                $message->to(config('mail.admin_email'))
                        ->subject('🚖 Nouvelle demande de prise en charge WhatsApp');
            });

            // Marquer comme notifié
            $request->update(['admin_notified_at' => now()]);

            Log::info('Pickup request notification sent', [
                'request_id' => $request->id,
                'location' => $request->pickup_location,
                'client_type' => $request->client_type,
                'phone' => $request->phone_number,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send pickup request notification', [
                'request_id' => $request->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
