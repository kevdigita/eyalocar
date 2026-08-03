<?php

namespace App\Http\Controllers;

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
use App\Models\Bonus;
use App\Models\User;
use DateTime;
use DateInterval;


use App\Mail\PaymentMail;
use App\Mail\ApprovePayment;
use App\Mail\DisapprovePayment;


class PaymentController extends Controller
{
    public function list()
    {
        if(Auth::user()->role=="admin" or auth()->user()->role=="commercial")
        {
            $payments=DB::table('payments')
            ->join('bookings','bookings.id','=','payments.payment_booking')
            ->join('users','users.id','=','bookings.booking_user')
            ->select('payments.*','users.lastname','users.firstname')
            ->orderBy('payments.id', 'desc')
            ->get();
        }
        elseif(Auth::user()->role=="staff")
        {
            $payments=DB::table('payments')
            ->join('bookings','bookings.id','=','payments.payment_booking')
            ->join('users','users.id','=','bookings.booking_user')
            ->where('users.id',Auth::user()->id)
            ->select('payments.*','users.lastname','users.firstname')
            ->orderBy('payments.id', 'desc')
            ->get();
        }
        else
        {
            $payments=DB::table('payments')
            ->join('bookings','bookings.id','=','payments.payment_booking')
            ->join('users','users.id','=','bookings.booking_user')
            ->where('users.id',Auth::user()->id)
            ->select('payments.*','users.lastname','users.firstname')
            ->orderBy('payments.id', 'desc')
            ->get();
        }
        return view('pages.list-payments',['p' => $payments]);
    } 
    
    public function add(Request $request)
    {
        $booking=Booking::find($request->booking_id);
        
        if(Auth::user()->id==$booking->booking_user)
        {
            $payment=new Payment();
            $payment->payment_amount=$request->payment_amount;
            $payment->payment_reference=date("Y/m/d h:i:s")."#".$booking->id."#".$request->payment_amount."#";
            $payment->payment_method="KKIAPAY";
            $payment->payment_booking=$booking->id;
            $payment->payment_date=date("Y/m/d");
            $payment->payment_status="Pending";
            $payment->save();

            $data=$payment->payment_reference;

            // ENVOI DE MAIL POUR NOTIFICATION DU PAIEMENT 
            $users=array();
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('COMMERCIAL_EMAIL'));

            try{
                Mail::to($users)->bcc($users)->queue(new PaymentMail($payment));
            }
            catch (Exception $e) {
                return view('pages.kkiapay',['payment' => $payment,'data' => $data]);
            }
            return view('pages.kkiapay',['payment' => $payment,'data' => $data]);
        }
        return back();
    }

    // FONCTION DE VALIDATION DE LA REQUETE
    public function verify(Request $request)
    {
        $p=Payment::find($request->payment_id);

        // RECUPERATION DES PARAMETRES
        $settings=Setting::orderby('id','asc')->get();
        $setting=$settings[0]; 

        // RECUPERATION DES INFORAMTIONS
        $paiements=DB::table('payments')
        ->leftJoin('bookings','bookings.id','=','payments.payment_booking')
        ->where('payments.id',$request->payment_id)
        ->get();
        
        if((Auth::user()->role=="admin" or auth()->user()->role=="commercial") and $p)
        {

            // GESTION DE BONUS
            if(count($paiements)>0 and $p->payment_method!="BONUS" and $p->admin_validation=="Pending")
            {
                // INSERTION DANS LA TABLE BONUS
                $bonus = new Bonus();
                $bonus->id_user = $paiements[0]->booking_user;
                $bonus->point = $p->payment_amount*$setting->pourcentage_bonus/100;
                $bonus->id_booking = $paiements[0]->payment_booking;
                $bonus->save();

                // MISE A JOUR DE L4UTILISATEUR
                $user = User::find($paiements[0]->booking_user);
                
                $user->bonus=$user->bonus+$p->payment_amount*$setting->pourcentage_bonus/100;
                $user->save();  
            }

            //CONTROLE POUR EVITER LES DOUBLES EMPLOIs
            if($p->payment_status=="Verified")
            {
                $payments=DB::table('payments')
                ->join('bookings','bookings.id','=','payments.payment_booking')
                ->join('users','users.id','=','bookings.booking_user')
                ->select('payments.*','users.lastname','users.firstname')
                ->orderBy('payments.id', 'desc')
                ->get();

                return view('pages.list-payments',['p' => $payments, 'err' => 'Ce paiement avait été validé avec succès entre temps!']);
            }

            

            // CHANGEMENT DU STATUT
            $p->payment_status="Verified";
            $p->admin_validation="Validated";
            $p->save();

            // VERIFICATION DE TOUS LES PAIEMENTS
            $verif1= Payment::where([['payment_booking',$p->payment_booking],['payment_status','Verified']])
            ->sum('payment_amount');

            $verif2= Booking::find($p->payment_booking);

            if($verif1>=$verif2->booking_amount)
            {
                $verif2->booking_status="Paid";
                $verif2->save();
            }

            // RETOUR 0 LA LISTE
            $payments=DB::table('payments')
            ->join('bookings','bookings.id','=','payments.payment_booking')
            ->join('users','users.id','=','bookings.booking_user')
            ->select('payments.*','users.lastname','users.firstname')
            ->orderBy('payments.id', 'desc')
            ->get();

            return view('pages.list-payments',['p' => $payments, 'success' => 'Le paiement à été validé avec succès!']);
        }
        return back();
    }

    // en cas dde rejet
    public function reject(Request $request)
    {
        $p=Payment::find($request->payment_id);

        if((Auth::user()->role=="admin" or auth()->user()->role=="commercial") and $p)
        {

            // CONTROLE POUR EVITER LES DOUBLES EMPLOIs
            if($p->payment_status=="Verified")
            {
                $payments=DB::table('payments')
                ->join('bookings','bookings.id','=','payments.payment_booking')
                ->join('users','users.id','=','bookings.booking_user')
                ->select('payments.*','users.lastname','users.firstname')
                ->orderBy('payments.id', 'desc')
                ->get();

                return view('pages.list-payments',['p' => $payments, 'err' => 'Ce paiement avait été validé avec succès entre temps!']);
            }

            $p->payment_status="Failed";
            $p->admin_validation="Invalidated";
            $p->save();

            // RETOUR 0 LA LISTE
            $payments=DB::table('payments')
            ->join('bookings','bookings.id','=','payments.payment_booking')
            ->join('users','users.id','=','bookings.booking_user')
            ->select('payments.*','users.lastname','users.firstname')
            ->orderBy('payments.id', 'desc')
            ->get();

            return view('pages.list-payments',['p' => $payments, 'success' => 'L\'état du paiement a été mis à échoué!']);
        }
        return back();
    }
}
