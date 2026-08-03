<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\RRDriver;
use App\Models\RequestDriver;
use App\Models\User;
use App\Models\WhatsAppConversation;
use App\Services\WhatsApp\MessageService;

class RRDriverController extends Controller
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
            $verif = RRDriver::where('request_id', '=', $request->request_id)
                ->where('driver_id', '=', $request->driver_id)->get();

            // SI OUI  SUPPRESSION
            if (count($verif) > 0 and $request->action == "11") {
                $rrdriver = RRDriver::find($verif[0]->id);
                $rrdriver->delete();
            } // SINOIN AJOUT
            elseif (count($verif) <= 0 and $request->action == "00") {
                $rrdriver = new RRDriver();
                $rrdriver->driver_id = $request->driver_id;
                $rrdriver->request_id = $request->request_id;
                $rrdriver->save();
            }
        }
    }

    // LA FONCTION SEND
    public function send(Request $request)
    {
        // RECHERCHE DE LA REQUETE
        $requestdriver = RequestDriver::find($request->request_id);
        if (Auth::user()->role != "staff" and $requestdriver) {
            $requestdriver->status = "Treated";
            $requestdriver->save();

            // RECHERCHE DU  CLIENT
            $user = User::find($requestdriver->user_id);

            // ========================================
            // NOTIFICATION FIREBASE (FCM)
            // ========================================
            $token = $user->device_token;
            $from = env('FCM_SERVER_KEY');
            $msg = array(
                'body'  => "Vous avez reçu des propositions de conducteur pour votre demande!",
                'title' => "Proposition de conducteur pour la demande #" . $request->request_id,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalodriver.jpeg",/*Default Icon*/
                'sound' => 'mySound'/*Default sound*/
            );

            $fields = array(
                'to'        => $token,
                'notification'  => $msg
            );

            $headers = array(
                'Authorization: key=' . $from,
                'Content-Type: application/json'
            );
            //#Send Reponse To FireBase Server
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
            if ($requestdriver->source === 'whatsapp' && $requestdriver->whatsapp_conversation_id) {
                $this->sendWhatsAppNotification($requestdriver, 'treated');
            }

            // RETOUR VERS LA PAGE DES DEMANDES
            $requestdrivers = RequestDriver::leftJoin('users', 'users.id', '=', 'request_drivers.user_id')
                ->orderby("created_at", 'desc')
                ->select('request_drivers.*', 'users.firstname', 'users.lastname', 'users.email', 'users.phone_number', 'users.city', 'users.address')
                ->get();

            return view('pages.list-requestdrivers', ['requestdrivers' => $requestdrivers]);
        }
        return view('pages.erreurs.403');
    }

    // LA FONCTION SEND NO
    public function sendno(Request $request)
    {
        // RECHERCHE DE LA REQUETE
        $requestdriver = RequestDriver::find($request->request_id);
        if (Auth::user()->role != "staff" and $requestdriver) {
            $requestdriver->status = "Not available";
            $requestdriver->save();

            // SUPPRESSION DES PROPOSITIONS ENVOYEES PAR ERREUR
            $verif = RRDriver::where('request_id', '=', $request->request_id)->delete();

            // RECHERCHE DU  CLIENT
            $user = User::find($requestdriver->user_id);

            // ========================================
            // NOTIFICATION FIREBASE (FCM)
            // ========================================
            $token = $user->device_token;
            $from = env('FCM_SERVER_KEY');
            $msg = array(
                'body'  => "Aucun conducteur disponible pour cette demande!",
                'title' => "Proposition de conducteur pour la demande #" . $request->request_id,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalodriver.jpeg",/*Default Icon*/
                'sound' => 'mySound'/*Default sound*/
            );

            $fields = array(
                'to'        => $token,
                'notification'  => $msg
            );

            $headers = array(
                'Authorization: key=' . $from,
                'Content-Type: application/json'
            );
            //#Send Reponse To FireBase Server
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
            if ($requestdriver->source === 'whatsapp' && $requestdriver->whatsapp_conversation_id) {
                $this->sendWhatsAppNotification($requestdriver, 'not_available');
            }

            // RETOUR VERS LA PAGE DES DEMANDES
            $requestdrivers = RequestDriver::leftJoin('users', 'users.id', '=', 'request_drivers.user_id')
                ->orderby("created_at", 'desc')
                ->select('request_drivers.*', 'users.firstname', 'users.lastname', 'users.email', 'users.phone_number', 'users.city', 'users.address')
                ->get();

            return view('pages.list-requestdrivers', ['requestdrivers' => $requestdrivers]);
        }
        return view('pages.erreurs.403');
    }

    /**
     * Envoyer une notification WhatsApp au client
     *
     * @param RequestDriver $requestdriver
     * @param string $type ('treated' ou 'not_available')
     * @return void
     */
    private function sendWhatsAppNotification(RequestDriver $requestdriver, string $type): void
    {
        try {
            $conversation = WhatsAppConversation::find($requestdriver->whatsapp_conversation_id);

            if (!$conversation) {
                \Log::warning('WhatsApp conversation not found', [
                    'request_id' => $requestdriver->id,
                    'conversation_id' => $requestdriver->whatsapp_conversation_id,
                ]);
                return;
            }

            // Construire l'URL de consultation
            $baseUrl = config('app.url'); // ou url('/')
            $consultationUrl = "{$baseUrl}demande-conducteurs?request_id={$requestdriver->id}";

            // Composer le message selon le type
            if ($type === 'treated') {
                $sent = $this->whatsappService->sendTemplateMessage(
                    $conversation,
                    'driver_request_treated',
                    [
                        $requestdriver->id,  // {{1}}
                        $consultationUrl,    // {{2}}
                    ]
                );
            } else {
                $sent = $this->whatsappService->sendTemplateMessage(
                    $conversation,
                    'driver_request_not_found',
                    [
                        $requestdriver->id,  // {{1}}
                        $consultationUrl,    // {{2}}
                    ]
                );
            }

            if ($sent) {
                \Log::info('WhatsApp notification sent successfully', [
                    'request_id' => $requestdriver->id,
                    'type' => $type,
                    'phone' => substr($conversation->phone_number, -4),
                ]);
            } else {
                \Log::error('Failed to send WhatsApp notification', [
                    'request_id' => $requestdriver->id,
                    'type' => $type,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Exception sending WhatsApp notification', [
                'request_id' => $requestdriver->id,
                'type' => $type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
