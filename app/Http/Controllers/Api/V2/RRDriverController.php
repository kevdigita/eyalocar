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
use App\Models\RRDriver;
use App\Models\User;


class RRDriverController extends Controller
{
    public function get(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'request_id' => 'required']
        );
        if($validator->fails())
        {
            return response()->json([
                    "message" => "Erreur de validation!",
                    "errors" => $validator->errors()
                ],422
            );
        }
        
        // Les jointures
        $rrdrivers = RRDriver::leftJoin('request_drivers','r_r_drivers.request_id','=','request_drivers.id')
        ->leftJoin('drivers','r_r_drivers.driver_id','=','drivers.id')
        ->where('request_drivers.user_id',auth()->user()->id)
        ->where('request_drivers.id',$request->request_id)
        ->select('drivers.*','r_r_drivers.status','r_r_drivers.request_id','r_r_drivers.id as rrdriver_id')
        ->get();
            
        // RETOUR DES INFORMATIONs
        return response()->json($rrdrivers,200);
    }

    // RESERVATION
    public function update(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'rrdriver_id' => 'required']
        );
        if($validator->fails())
        {
            return response()->json([
                    "message" => "Erreur de validation!",
                    "errors" => $validator->errors()
                ],422
            );
        }
        // ENREGISTREMENT DES DEMANDES
        $rrdrivers =RRDriver::leftJoin('request_drivers','r_r_drivers.request_id','=','request_drivers.id')
        ->where('r_r_drivers.id',$request->rrdriver_id)
        ->where('request_drivers.user_id','=',auth()->user()->id)
        ->get();

        if(count($rrdrivers)==0)
        return response()->json(['message' => 'Impossible d\'afficher cette page'], 200);
        else{

            // INSERTION PROPREMENT DIT
            $rrdriver=RRDriver::find($request->rrdriver_id);
            $rrdriver->status="reserved";
            $rrdriver->save();
        }
        
        // ENVOI DE NOTIFICATION
        $user=User::find($rrcars[0]->user_id);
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

       

        $from = env('FCM_SERVER_KEY');
        $msg = array
              (
                'body'  => "Merci de prendre en compte cette reservation de véhicule!",
                'title' => "Reservation de conducteur effective de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
                'sound' => 'mySound',/*Default sound*/
                'click_action'  => 'https://otrade-company.com/view-requestdrivers?request_id='.$rrdriver->request_id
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

        return response()->json("Reservation éffectuée avec succès!",200);
    }
}