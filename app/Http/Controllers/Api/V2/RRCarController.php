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
use App\Models\Category;
use App\Models\RequestCar;
use App\Models\RRCar;
use App\Models\User;


class RRCarController extends Controller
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
        $rrcars = RRCar::leftJoin('request_cars','r_r_cars.request_id','=','request_cars.id')
        ->leftJoin('cars','r_r_cars.car_id','=','cars.id')
        ->leftJoin('categories','categories.id','=','cars.car_category')
        ->where('request_cars.user_id',auth()->user()->id)
        ->where('request_cars.id',$request->request_id)
        ->select('cars.*','r_r_cars.status','r_r_cars.request_id','categories.category_name','r_r_cars.id as rrcar_id')
        ->get();

        
        // RETOUR DES INFORMATIONs
        if(count($rrcars)>0)
        return response()->json($rrcars,200);
        else
        return response()->json(["Pas de véhicule disponible pour cette demande"],200);            
    }

    // RESERVATION
    public function update(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'rrcar_id' => 'required']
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
        $rrcars =RRCar::leftJoin('request_cars','r_r_cars.request_id','=','request_cars.id')
        ->where('r_r_cars.id',$request->rrcar_id)
        ->where('request_cars.user_id','=',auth()->user()->id)
        ->get();

        if(count($rrcars)==0)
        return response()->json(['message' => 'Impossible d\'afficher cette page'], 200);
        else{

            // INSERTION PROPREMENT DIT
            $rrcar=RRCar::find($request->rrcar_id);
            $rrcar->status="reserved";
            $rrcar->save();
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
                'title' => "Reservation de véhicule effective de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
                'sound' => 'mySound',/*Default sound*/
                'click_action'  => 'https://otrade-company.com/view-requestcars?request_id='.$rrcar->request_id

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