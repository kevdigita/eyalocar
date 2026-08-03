<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Session;
use App\User;
use DB;
use App\ProfileMeta;
use App\PrivacyPolicy;
use App\Faq;
use App\Guidelines;
class AdminController extends Controller
{
    function test(){
        $token = "es0ZIgtzY1w:APA91bGDPutgkFKL8Bc3EAQvC9wtAYIrLXh_cczBZpF0bNKvnAYn5sjPsdDP4N2lzJuaaUgtvZiw_aEkRPq_y-4Ij1It8SykhPan8DL2XOZP8rYkrgeYpAUBBV2TtUTgrrRatZ_5yOxo";  
        $from = "BOZ1dOjedVnnjMhtbhqaNRHXTHDNPAr30ht49GO0qDFaVgDUNbUNUJayMvjVdRHW-I4oboJ5KLVC7JJFgyiP_Jg";
        $msg = array
              (
                'body'  => "Testing Testing",
                'title' => "Hi, From Raj",
                'receiver' => 'erw',
                'icon'  => "https://image.flaticon.com/icons/png/512/270/270014.png",/*Default Icon*/
                'sound' => 'mySound'/*Default sound*/
              );

        $fields = array
                (
                    'to'        => $token,
                    'notification'  => $msg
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
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
        $result = curl_exec($ch );
        dd($result);
        curl_close( $ch );
    }
}