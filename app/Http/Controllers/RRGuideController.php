<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\RRGuide;
use App\Models\RequestGuide;
use App\Models\User;
use App\Models\WhatsAppConversation;
use App\Services\WhatsApp\MessageService;

class RRGuideController extends Controller
{
    protected $whatsappService;

    public function __construct(MessageService $whatsappService)
    {
        $this->whatsappService = $whatsappService;
    }

    // LA FONCTION add
    public function add(Request $request)
    {
        if (Auth::user()->role != "staff") {
            $verif = RRGuide::where('request_id', '=', $request->request_id)
                ->where('guide_id', '=', $request->guide_id)->get();

            // SI OUI  SUPPRESSION
            if (count($verif) > 0 and $request->action == "11") {
                $rrguide = RRGuide::find($verif[0]->id);
                $rrguide->delete();
            } // SINOIN AJOUT
            elseif (count($verif) <= 0 and $request->action == "00") {
                $rrguide = new RRGuide();
                $rrguide->guide_id = $request->guide_id;
                $rrguide->request_id = $request->request_id;
                $rrguide->save();
            }
        }
    }

    // LA FONCTION SEND
    public function send(Request $request)
    {
        $requestguide = RequestGuide::find($request->request_id);
        if (Auth::user()->role != "staff" and $requestguide) {
            $requestguide->status = "Treated";
            $requestguide->save();

            $user = User::find($requestguide->user_id);

            // ========================================
            // NOTIFICATION FIREBASE (FCM)
            // ========================================
            $token = $user->device_token;
            $from = env('FCM_SERVER_KEY');
            $msg = array(
                'body'  => "Vous avez reçu des propositions de guide pour votre demande!",
                'title' => "Proposition de guide pour la demande #" . $request->request_id,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",
                'sound' => 'mySound'
            );

            $fields = array(
                'to'        => $token,
                'notification'  => $msg
            );

            $headers = array(
                'Authorization: key=' . $from,
                'Content-Type: application/json'
            );
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            $result = curl_exec($ch);
            curl_close($ch);

            // ========================================
            // NOTIFICATION WHATSAPP
            // ========================================
            if ($requestguide->source === 'whatsapp' && $requestguide->whatsapp_conversation_id) {
                $this->sendWhatsAppNotification($requestguide, 'treated');
            }

            $requestguides = RequestGuide::leftJoin('users', 'users.id', '=', 'request_guides.user_id')
                ->orderby("created_at", 'desc')
                ->select('request_guides.*', 'users.firstname', 'users.lastname', 'users.email', 'users.phone_number', 'users.city', 'users.address')
                ->get();

            return view('pages.list-requestguides', ['requestguides' => $requestguides]);
        }
        return view('pages.erreurs.403');
    }

    // LA FONCTION SEND NO
    public function sendno(Request $request)
    {
        $requestguide = RequestGuide::find($request->request_id);
        if (Auth::user()->role != "staff" and $requestguide) {
            $requestguide->status = "Not available";
            $requestguide->save();

            // SUPPRESSION DES PROPOSITIONS ENVOYEES PAR ERREUR
            $verif = RRGuide::where('request_id', '=', $request->request_id)->delete();

            $user = User::find($requestguide->user_id);

            // ========================================
            // NOTIFICATION FIREBASE (FCM)
            // ========================================
            $token = $user->device_token;
            $from = env('FCM_SERVER_KEY');
            $msg = array(
                'body'  => "Aucun guide disponible pour cette demande!",
                'title' => "Proposition de guide pour la demande #" . $request->request_id,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",
                'sound' => 'mySound'
            );

            $fields = array(
                'to'        => $token,
                'notification'  => $msg
            );

            $headers = array(
                'Authorization: key=' . $from,
                'Content-Type: application/json'
            );
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            $result = curl_exec($ch);
            curl_close($ch);

            // ========================================
            // NOTIFICATION WHATSAPP
            // ========================================
            if ($requestguide->source === 'whatsapp' && $requestguide->whatsapp_conversation_id) {
                $this->sendWhatsAppNotification($requestguide, 'not_available');
            }

            $requestguides = RequestGuide::leftJoin('users', 'users.id', '=', 'request_guides.user_id')
                ->orderby("created_at", 'desc')
                ->select('request_guides.*', 'users.firstname', 'users.lastname', 'users.email', 'users.phone_number', 'users.city', 'users.address')
                ->get();

            return view('pages.list-requestguides', ['requestguides' => $requestguides]);
        }
        return view('pages.erreurs.403');
    }

    /**
     * Envoyer une notification WhatsApp au client
     *
     * @param RequestGuide $requestguide
     * @param string $type ('treated' ou 'not_available')
     * @return void
     */
    private function sendWhatsAppNotification(RequestGuide $requestguide, string $type): void
    {
        try {
            $conversation = WhatsAppConversation::find($requestguide->whatsapp_conversation_id);

            if (!$conversation) {
                \Log::warning('WhatsApp conversation not found', [
                    'request_id' => $requestguide->id,
                    'conversation_id' => $requestguide->whatsapp_conversation_id,
                ]);
                return;
            }

            $baseUrl = config('app.url');
            $consultationUrl = "{$baseUrl}demande-guides?request_id={$requestguide->id}";

            if ($type === 'treated') {
                $sent = $this->whatsappService->sendTemplateMessage(
                    $conversation,
                    'guide_request_treated',
                    [
                        $requestguide->id,  // {{1}}
                        $consultationUrl,   // {{2}}
                    ]
                );
            } else {
                $sent = $this->whatsappService->sendTemplateMessage(
                    $conversation,
                    'guide_request_not_found',
                    [
                        $requestguide->id,  // {{1}}
                        $consultationUrl,   // {{2}}
                    ]
                );
            }

            if ($sent) {
                \Log::info('WhatsApp notification sent successfully', [
                    'request_id' => $requestguide->id,
                    'type' => $type,
                    'phone' => substr($conversation->phone_number, -4),
                ]);
            } else {
                \Log::error('Failed to send WhatsApp notification', [
                    'request_id' => $requestguide->id,
                    'type' => $type,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Exception sending WhatsApp notification', [
                'request_id' => $requestguide->id,
                'type' => $type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
