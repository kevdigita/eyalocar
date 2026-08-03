<?php

namespace App\Http\Controllers\Api\V1;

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

use App\Mail\PaymentMail;


class PaymentController extends Controller
{


    public function list(Request $request)
    {
        $payments=DB::table('payments')
        ->join('bookings','bookings.id','=','payments.payment_booking')
        ->join('users','users.id','=','bookings.booking_user')
        ->where('users.id',$request->id)
        ->select('payments.*','users.lastname','users.firstname')
        ->orderBy('payments.id', 'desc')
        ->get();
       
        return response()->json(['payments' => $payments]);
    } 



    
    public function add(Request $request)
    {
        $booking=Booking::find($request->booking_id);
        
        if($request->booking_user==$booking->booking_user)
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
                return response()->json(["data"=>['payment' => $payment,'data' => $data]],200);
            }
            return response()->json(["data"=>['payment' => $payment,'data' => $data]],200);
        }
        return response()->json(["data"=>['message'=>'Accès non autorisé!']],403);
    }

}
