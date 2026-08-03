<?php

namespace App\Listeners;

use App\Events\NewDriverRequestCreated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendDriverRequestNotification
{
    public function handle(NewDriverRequestCreated $event): void
    {
        $request = $event->request;

        try {
            Mail::send('emails.driver-request-notification', ['request' => $request], function ($message) {
                $message->to(config('mail.admin_email'))
                        ->subject('👨‍✈️ Nouvelle demande de chauffeur WhatsApp');
            });

            $request->update(['admin_notified_at' => now()]);

            Log::info('Driver request notification sent', ['request_id' => $request->id]);

        } catch (\Exception $e) {
            Log::error('Failed to send driver request notification', [
                'request_id' => $request->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
