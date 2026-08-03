<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\RRCar;
use App\Models\RequestCar;
use App\Models\User;
use App\Models\WhatsAppConversation;
use App\Services\WhatsApp\MessageService;

class RRCarController extends Controller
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
            $verif = RRCar::where('request_id', '=', $request->request_id)
                ->where('car_id', '=', $request->car_id)->get();

            // SI OUI  SUPPRESSION
            if (count($verif) > 0 and $request->action == "11") {
                $rrcar = RRCar::find($verif[0]->id);
                $rrcar->delete();
            } // SINOIN AJOUT
            elseif (count($verif) <= 0 and $request->action == "00") {
                $rrcar = new RRCar();
                $rrcar->car_id = $request->car_id;
                $rrcar->request_id = $request->request_id;
                $rrcar->save();
            }
        }
    }

    // LA FONCTION SEND
    public function send(Request $request)
    {
        // RECHERCHE DE LA REQUETE
        $requestcar = RequestCar::find($request->request_id);
        if (Auth::user()->role != "staff" and $requestcar) {
            $requestcar->status = "Treated";
            $requestcar->save();

            // RECHERCHE DU  CLIENT
            $user = User::find($requestcar->user_id);

            // ========================================
            // NOTIFICATION FIREBASE (FCM)
            // ========================================
            $token = $user->device_token;
            $from = env('FCM_SERVER_KEY');
            $msg = array(
                'body'  => "Vous avez reçu des propositions de véhicule pour votre demande!",
                'title' => "Proposition de véhicule pour la demande #" . $request->request_id,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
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
            if ($requestcar->source === 'whatsapp' && $requestcar->whatsapp_conversation_id) {
                $this->sendWhatsAppNotification($requestcar, 'treated');
            }

            // RETOUR VERS LA PAGE DES DEMANDES
            $requestcars = DB::table('request_cars')->leftJoin('categories', 'categories.id', '=', 'request_cars.category_id')
                ->leftJoin('users', 'users.id', '=', 'request_cars.user_id')
                ->orderby("created_at", 'desc')
                ->select('request_cars.*', 'categories.category_name', 'users.firstname', 'users.lastname', 'users.email', 'users.phone_number', 'users.city', 'users.address')
                ->get();

            return view('pages.list-requestcars', ['requestcars' => $requestcars]);
        }
        return view('pages.erreurs.403');
    }

    // LA FONCTION SEND NO
    public function sendno(Request $request)
    {
        // RECHERCHE DE LA REQUETE
        $requestcar = RequestCar::find($request->request_id);
        if (Auth::user()->role != "staff" and $requestcar) {
            $requestcar->status = "Not available";
            $requestcar->save();

            // SUPPRESSION DES PROPOSITIONS ENVOYEES PAR ERREUR
            $verif = RRCar::where('request_id', '=', $request->request_id)->delete();

            // RECHERCHE DU  CLIENT
            $user = User::find($requestcar->user_id);

            // ========================================
            // NOTIFICATION FIREBASE (FCM)
            // ========================================
            $token = $user->device_token;
            $from = env('FCM_SERVER_KEY');
            $msg = array(
                'body'  => "Aucun véhicule disponible pour cette demande!",
                'title' => "Proposition de véhicule pour la demande #" . $request->request_id,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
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
            if ($requestcar->source === 'whatsapp' && $requestcar->whatsapp_conversation_id) {
                $this->sendWhatsAppNotification($requestcar, 'not_available');
            }

            // RETOUR VERS LA PAGE DES DEMANDES
            $requestcars = DB::table('request_cars')->leftJoin('categories', 'categories.id', '=', 'request_cars.category_id')
                ->leftJoin('users', 'users.id', '=', 'request_cars.user_id')
                ->orderby("created_at", 'desc')
                ->select('request_cars.*', 'categories.category_name', 'users.firstname', 'users.lastname', 'users.email', 'users.phone_number', 'users.city', 'users.address')
                ->get();

            return view('pages.list-requestcars', ['requestcars' => $requestcars]);
        }
        return view('pages.erreurs.403');
    }

    /**
     * Envoyer une notification WhatsApp au client
     *
     * @param RequestCar $requestcar
     * @param string $type ('treated' ou 'not_available')
     * @return void
     */
    private function sendWhatsAppNotification(RequestCar $requestcar, string $type): void
    {
        try {
            $conversation = WhatsAppConversation::find($requestcar->whatsapp_conversation_id);

            if (!$conversation) {
                \Log::warning('WhatsApp conversation not found', [
                    'request_id' => $requestcar->id,
                    'conversation_id' => $requestcar->whatsapp_conversation_id,
                ]);
                return;
            }

            // Construire l'URL de consultation
            $baseUrl = config('app.url'); // ou url('/')
            $consultationUrl = "{$baseUrl}demande-voiture?request_id={$requestcar->id}";

            // Composer le message selon le type
            if ($type === 'treated') {
                $sent = $this->whatsappService->sendTemplateMessage(
                    $conversation,
                    'vehicle_request_treated',
                    [
                        $requestcar->id,    // {{1}} = numéro demande
                        $consultationUrl,   // {{2}} = lien
                    ]
                );
            } else {
                $sent = $this->whatsappService->sendTemplateMessage(
                    $conversation,
                    'vehicle_request_not_found',
                    [
                        $requestcar->id,    // {{1}}
                        $consultationUrl,   // {{2}}
                    ]
                );
            }

            if ($sent) {
                \Log::info('WhatsApp notification sent successfully', [
                    'request_id' => $requestcar->id,
                    'type' => $type,
                    'phone' => substr($conversation->phone_number, -4),
                ]);
            } else {
                \Log::error('Failed to send WhatsApp notification', [
                    'request_id' => $requestcar->id,
                    'type' => $type,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Exception sending WhatsApp notification', [
                'request_id' => $requestcar->id,
                'type' => $type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
