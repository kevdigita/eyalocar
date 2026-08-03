<?php

namespace App\Listeners;

use App\Events\NewGuideRequestCreated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendGuideRequestNotification
{
    public function handle(NewGuideRequestCreated $event): void
    {
        $request = $event->request;

        try {
            Mail::send('emails.guide-request-notification', ['request' => $request], function ($message) {
                $message->to(config('mail.admin_email'))
                        ->subject('🧭 Nouvelle demande de guide WhatsApp');
            });

            $request->update(['admin_notified_at' => now()]);

            Log::info('Guide request notification sent', ['request_id' => $request->id]);

        } catch (\Exception $e) {
            Log::error('Failed to send guide request notification', [
                'request_id' => $request->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
