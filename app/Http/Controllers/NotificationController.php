<?php

namespace App\Http\Controllers;
use Edujugon\PushNotification\PushNotification;

class NotificationController extends Controller
{
    public function index(){
        return view('pages.firebase.firebase');
    }

    public function test(){
        $token = "fupvQ7L1QEiT9vFEIn11-_:APA91bGFQ7LMxxkLpXLKPMWy3LhBb5kR5SkUMFqoyA9OZNZFZsyP--pZKcm-FijpMZtgSoUdoMZGsgmN8PbbDVuDhExK1StnanqgU4hrr5WmhtmAEnUkTJ6BWOZcHVk8NYv402EkDB-w";  
        $from = env('FCM_SERVER_KEY');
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

    public function sendNotification()
    {
        $push = new PushNotification('fcm');

        $tokens = ['device_token_1', 'device_token_2']; // Les Device Tokens des appareils cibles

        $data = [
            'title' => 'Notification Title',
            'body' => 'Notification Body',
        ];

        $push->setMessage([
            'notification' => [
                'title' => $data['title'],
                'body' => $data['body'],
                'sound' => 'default',
            ],
            'data' => $data,
        ])
        ->setApiKey(config('push.fcm.apiKey'))
        ->setDevicesToken($tokens)
        ->send()
        ->getFeedback();
    }
}
