<?php

namespace App\Services\Notification;

use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminNotificationService
{
    /**
     * Notifie l'admin d'une nouvelle demande
     */
    public function notifyNewRequest(ServiceRequest $request): void
    {
        if ($request->admin_notified) {
            return; // Déjà notifié
        }

        try {
            // Email à l'admin
            Mail::to(config('mail.admin_email'))->send(
                new \App\Mail\NewServiceRequestMail($request)
            );

            // Marquer comme notifié
            $request->update(['admin_notified' => true]);

            Log::info('Admin notified', [
                'service_request_id' => $request->id,
                'service_type' => $request->service_type->value,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to notify admin', [
                'service_request_id' => $request->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
