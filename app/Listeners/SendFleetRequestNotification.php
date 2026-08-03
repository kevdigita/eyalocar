<?php

namespace App\Listeners;

use App\Events\NewFleetRequestCreated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendFleetRequestNotification
{
    /**
     * Handle the event.
     */
    public function handle(NewFleetRequestCreated $event): void
    {
        $request = $event->request;

        try {
            // Envoyer l'email à l'admin
            Mail::send('emails.fleet-request-notification', ['request' => $request], function ($message) use ($request) {
                $message->to(config('mail.admin_email'))
                        ->subject('📋 Nouvelle demande de gestion de flotte WhatsApp');

                // Envoyer une copie à l'email du client si fourni
                if ($request->email) {
                    $message->cc($request->email);
                }
            });

            // Marquer comme notifié
            $request->update(['admin_notified_at' => now()]);

            Log::info('Fleet request notification sent', [
                'request_id' => $request->id,
                'type' => $request->request_type,
                'phone' => $request->phone_number,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send fleet request notification', [
                'request_id' => $request->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
