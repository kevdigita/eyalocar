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

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;

use DateTime;
use DateInterval;



use App\Mail\PaymentMail;


class PaymentController extends Controller
{

    public function list(Request $request)
    {
        $payments=DB::table('payments')
        ->join('bookings','bookings.id','=','payments.payment_booking')
        ->join('users','users.id','=','bookings.booking_user')
        ->where('users.id',Auth::user()->id)
        ->select('payments.*','users.lastname','users.firstname')
        ->orderBy('payments.id', 'desc')
        ->get();
        return response()->json($payments,200);
    } 

    // AJOUT  DE PAIEMENT
    public function add(Request $request)
    {
        // RECHERCHE DE LA RESERVATION
        $booking=Booking::find($request->booking_id);

        // RECUPERATION DES PARAMETRES
        $settings=Setting::orderby('id','asc')->get();
        $setting=$settings[0]; 

        // RECUPERATION DE LA LIGNE DE L'UTILISATEUR
        $user = User::find($booking->booking_user);
        // VERIFICARTION DE L'UTILISATEUR QUI  PAIE
        if(Auth::user()->id==$booking->booking_user)
        {
            $payment=new Payment();
            // RECUPERATION DES PARAMETRES
            $settings=Setting::orderby('id','asc')->get();
            $setting=$settings[0]; 

            // CONTROLE DE LA METHODE DE PAIEMENT 
            if(($setting->allow_bonus==1) &&  ($user->bonus >= ($request->payment_amount)))
            {
                // Diminution de user bonus
                $user->bonus = $user->bonus-$request->payment_amount;
                $user->save();
                $payment->payment_method="BONUS";
            }
            else
                $payment->payment_method="KKIAPAY";


            $payment->payment_amount=$request->payment_amount;
            $payment->payment_reference=date("Y/m/d h:i:s")."#".$booking->id."#".$payment->payment_amount."#";
            $payment->payment_booking=$booking->id;
            $payment->payment_date=date("Y/m/d");
            $payment->payment_status="Verified";
            $payment->save();

            // VERIFICATION DE TOUS LES PAIEMENTS & CHANGEMENT DU  STATUT DE LA RESERVATION
            $verif1= Payment::where([['payment_booking',$payment->payment_booking],['payment_status','Verified']])
            ->sum('payment_amount');

            $verif2= Booking::find($payment->payment_booking);

            if($verif1>=$verif2->booking_amount)
            {
                $verif2->booking_status="Paid";
                $verif2->save();
            }
            // FIN 


            $data=$payment->payment_reference;
            // ENVOI DE MAIL POUR NOTIFICATION DU PAIEMENT 
            $users=array();
            // RECHERCHE DE l'ADRESSE EMAIL DU  PAYEUR
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,Auth::user()->email);
            // CONTROLE DE LA METHODE DE PAIEMENT 
            try{
                Mail::to($users)->bcc($users)->queue(new PaymentMail($payment));
            }
            catch (Exception $e) {
                return response()->json(['data' => $data],200);
            }
            return response()->json(['data' => $data],200);
        }
        return response()->json('Accès non autorisé!',403);
    }

}
