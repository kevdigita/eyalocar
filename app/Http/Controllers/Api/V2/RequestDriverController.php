<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;


use App\Models\RequestDriver;
use App\Models\User;

use App\Mail\RequestDriverMail;



class RequestDriverController extends Controller
{
    public function add(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'tranche_age' => 'required',
            'permis' => 'required']
        );
        if($validator->fails())
        {
            return response()->json([
                    "message" => "Erreur de validation!",
                    "errors" => $validator->errors()
                ],422
            );
        }
        

        // INSERTION PROPREMENT DIT
        $requestdriver=new RequestDriver();
        $requestdriver->permis=$request->permis;
        $requestdriver->user_id=auth()->user()->id;
        $requestdriver->tranche_age=$request->tranche_age;
        // ENREGISTREMENT
        if($requestdriver->save())
        {
            // RECHERCHE DE L'INFORMATION
            $requestdrivers=DB::table('request_drivers')->leftJoin('users','users.id','=','request_drivers.user_id')
            ->where('request_drivers.id','=',$requestdriver->id)
            ->orderby("created_at",'desc')
            ->select('request_drivers.*','users.firstname', 'users.lastname','users.email','users.phone_number','users.city','users.address')
            ->get();

            $r=$requestdrivers[0];

            //var_dump($r);die();
            // ENVOI DE MAIL
            $users=array();
            array_push($users,$r->email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('LOGISTIQUE_EMAIL'));
            array_push($users,env('COMMERCIAL_EMAIL'));

            try{
                Mail::to($users)->bcc($users)->queue(new RequestDriverMail($r));               
            }
            // si le try ne marche pas > exception ici
            catch (Exception $e) {
                return response()->json($bookings,403);
            } 
        }        
        
        // ENVOI DE NOTIFICATION
        $user=User::find($requestdriver->user_id);
        $user1=User::find(1);
        $user2=User::find(66);
        $user3=User::find(67);
        // Envoi de notification
        $token1 = $user1->device_token;  
        $token2 = $user2->device_token;  
        $token3 = $user3->device_token; 
        $tokens=[];

        // FONCTION POUR LE TRI AVANT AJOUT
        if($token1)
        $tokens[]=$token1;

        if($token2)
        $tokens[]=$token2;

        if($token3)
        $tokens[]=$token3;

        //var_dump($tokens);die();


        $from = env('FCM_SERVER_KEY');
        $msg = array
              (
                'body'  => "Merci de traiter cette demande de conducteur!",
                'title' => "Demande de conducteur de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
                'sound' => 'mySound',/*Default sound*/
                'click_action'  => 'https://otrade-company.com/view-requestdrivers?request_id='.$requestdriver->id
              );

        $fields = array
                (
                    'registration_ids'        => $tokens,
                    'notification'  => $msg,
                    'data'  => $msg
                );

        $headers = array
                (
                    'Authorization: key=' . $from,
                    'Content-Type: application/json'
                );
        //#Send Reponse To FireBase Server 
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, false );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
        $result = curl_exec($ch );
        //dd($result);
        curl_close( $ch );

        return response()->json("Demande envoyée avec succès!",200);
    }

    // GET ALL REQUEST
    public function get(Request $request)
    {
        $requestdrivers=RequestDriver::where('user_id','=',auth()->user()->id)
        ->orderby("updated_at",'desc')
        ->get();
        // RETOURS DES REQUESTS
        return response()->json($requestdrivers,200);
    }
}