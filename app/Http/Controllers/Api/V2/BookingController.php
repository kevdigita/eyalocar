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

use App\Models\Car;
use App\Models\User;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;

use App\Mail\BookingMail;
use App\Mail\ApproveBooking;
use App\Mail\ConfirmBooking;
use App\Mail\DisapproveBooking;

use DateTime;
use DateInterval;



use App\Mail\PaymentMail;


class BookingController extends Controller
{
    public function list(Request $request)
    {
        
        
        $bookings = DB::table('bookings')
        ->join('cars', 'cars.id', '=', 'bookings.booking_car')
        ->leftJoin('categories','categories.id','=','cars.car_category')
        ->join('users', 'users.id', '=', 'bookings.booking_user')
        ->leftJoin('payments', function ($join) {
            $join->on('payments.payment_booking', '=', 'bookings.id')
                ->where('payments.payment_status', '=', 'Verified'); // Filter payments by status
        })
        ->where('bookings.booking_user', auth()->user()->id)
        ->select('cars.car_name','cars.car_reg_no',
        'categories.category_name',
        'cars.car_features','cars.car_exterior_img',
        'cars.car_status','bookings.*',
        DB::raw('COALESCE(SUM(payments.payment_amount), 0) AS total_payments'), // Calculate total payments
        DB::raw('bookings.booking_amount - COALESCE(SUM(payments.payment_amount), 0) AS remaining_amount') // Calculate remaining amount
        )
        ->groupBy('bookings.id','bookings.booking_car'
        ,'bookings.booking_user'
        ,'bookings.booking_price'
        ,'bookings.booking_amount'
        ,'bookings.booking_days'
        ,'bookings.booking_date'
        ,'bookings.booking_he'
        ,'bookings.booking_le'
        ,'bookings.booking_ld'
        ,'bookings.booking_de'
        ,'bookings.booking_dd'
        ,'bookings.booking_ifu'
        ,'bookings.booking_society'
        ,'bookings.booking_circuit'
        ,'bookings.booking_phone_number'
        ,'bookings.created_at'
        ,'bookings.updated_at'
        ,'bookings.booking_status','cars.car_name','cars.car_reg_no',
        'categories.category_name',
        'cars.car_features','cars.car_exterior_img',
        'cars.car_status') // Group by booking ID to avoid duplicate rows
        ->orderBy('bookings.id', 'desc')
        ->get();


        return response()->json($bookings,200);
    }

    public function see(Request $request)
    {
        $booking=Booking::find($request->booking_id);

        if($booking)
        {
            if(auth()->user()->role=="staff" and auth()->user()->id == $booking->booking_user)
            {
                $cc=DB::table('bookings')
                ->join('cars','cars.id','=','bookings.booking_car')
                ->join('users','users.id','=','bookings.booking_user')
                ->where('bookings.id',$request->booking_id)
                ->select('bookings.*','cars.car_category','cars.car_name','cars.car_reg_no','cars.car_exterior_img','cars.car_front_img','cars.car_rear_img','users.firstname',
                'users.lastname','users.city','users.type_identifier',
                'users.identifier','users.phone_number','users.email')
                ->orderBy('cars.id', 'desc')
                ->get();

                

                $c=$cc[0];

                return response()->json($c,200);
            }
            else
                return response()->json(['message' => 'Accès non autorisé!'],403);
        }
        return response()->json(['message' => 'Impossible de trouver la réservation!'],403);

    }

    // AJOUT DE RESERVATION
    public function add(Request $request)
    {
        $booking = new Booking();
        $car=Car::find($request->car_id);
        
        if($car->id==$request->car_id)
        {
            // VERIFICATION DU PROPRIETAIRE DU VEHICULE
            //$user=User::find($car->car_owner);
            $booking->booking_status='Approved';
            // FIN ET MISE A JOUR DU CONTEXTE

            $booking->booking_car=$car->id;
            $booking->booking_user=auth()->user()->id;
            $booking->booking_price=$car->car_price;
            $booking->booking_society=$request->booking_society;
            $booking->booking_phone_number=$request->booking_phone_number;
            $booking->booking_ifu=$request->booking_ifu;
            $booking->booking_circuit=$request->booking_circuit;
            $booking->booking_le=$request->booking_le;
            $booking->booking_ld=$request->booking_ld;
            $booking->booking_he=$request->booking_he;
            

            $origin = date_create($request->booking_de);
            $target = date_create($request->booking_dd);
            $interval = date_diff($origin, $target);

            $booking->booking_de=$origin;
            $booking->booking_dd=$target;
            $booking->booking_days= intval($interval->format('%a'))+1;
            $booking->booking_amount=$car->car_price*(intval($interval->format('%a'))+1);
            $booking->booking_date=date("Y/m/d");

            // ACTION APRES ENREGISTREMENT DE LA RESERVATION 
            if($booking->save())
            {
                // RECUPERATION DES PARAMETRES
                $settings=Setting::orderby('id','asc')->get();
                $setting=$settings[0]; 

                // RECUPERATION DE LA LIGNE DE L'UTILISATEUR
                $user = User::find($booking->booking_user);
            
                $payment=new Payment();
                

                // CONTROLE DE LA METHODE DE PAIEMENT 
                if(($setting->allow_bonus==1) && ($user->bonus >= ($booking->booking_amount*$setting->minimum_paiement/100)) && ($user->bonus >= ($request->payment_amount)))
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

                try{
                    Mail::to($users)->bcc($users)->queue(new PaymentMail($payment));
                }
                catch (Exception $e) {
                    
                }               
            }

            $bookings = DB::table('bookings')
        ->join('cars', 'cars.id', '=', 'bookings.booking_car')
        ->leftJoin('categories','categories.id','=','cars.car_category')
        ->join('users', 'users.id', '=', 'bookings.booking_user')
        ->leftJoin('payments', function ($join) {
            $join->on('payments.payment_booking', '=', 'bookings.id')
                ->where('payments.payment_status', '=', 'Verified'); // Filter payments by status
        })
        ->where('bookings.booking_user', auth()->user()->id)
        ->select('cars.car_name','cars.car_reg_no',
        'categories.category_name',
        'cars.car_features','cars.car_exterior_img',
        'cars.car_status','bookings.*',
        DB::raw('COALESCE(SUM(payments.payment_amount), 0) AS total_payments'), // Calculate total payments
        DB::raw('bookings.booking_amount - COALESCE(SUM(payments.payment_amount), 0) AS remaining_amount') // Calculate remaining amount
        )
        ->groupBy('bookings.id','bookings.booking_car'
        ,'bookings.booking_user'
        ,'bookings.booking_price'
        ,'bookings.booking_amount'
        ,'bookings.booking_days'
        ,'bookings.booking_date'
        ,'bookings.booking_he'
        ,'bookings.booking_le'
        ,'bookings.booking_ld'
        ,'bookings.booking_de'
        ,'bookings.booking_dd'
        ,'bookings.booking_ifu'
        ,'bookings.booking_society'
        ,'bookings.booking_circuit'
        ,'bookings.booking_phone_number'
        ,'bookings.created_at'
        ,'bookings.updated_at'
        ,'bookings.booking_status','cars.car_name','cars.car_reg_no',
        'categories.category_name',
        'cars.car_features','cars.car_exterior_img',
        'cars.car_status') // Group by booking ID to avoid duplicate rows
        ->orderBy('bookings.id', 'desc')
        ->get();

            // RECUPERATION DE L'INFORMATION POUR L'ENVOI DE MAIL
            $bs=DB::table('bookings')
            ->join('cars','cars.id','=','bookings.booking_car')
            ->join('users','users.id','=','bookings.booking_user')
            ->join('categories','categories.id','=','cars.car_category')
            ->select('bookings.*','cars.car_name','cars.car_reg_no','cars.car_front_img','cars.car_rear_img','users.firstname',
            'users.lastname','users.city','users.type_identifier',
            'users.identifier','users.phone_number','users.email','categories.id as cat_id')       
            ->where('bookings.booking_user', auth()->user()->id)
                ->where('bookings.id', $booking->id)
                ->get();

            $b=$bs[0];

             //ENVOI DE MAIL
            $users=array();
            array_push($users,$b->email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('LOGISTIQUE_EMAIL'));
            array_push($users,env('COMMERCIAL_EMAIL'));

            try{
                Mail::to($users)->bcc($users)->queue(new BookingMail($b));               
            }
            // si le try ne marche pas > exception ici
            catch (Exception $e) {
                return response()->json($bookings,403);
            } 
            // VERIFICATION AVANT REETOUR DES PAGES SOIT DE PAIEMENT OU D4'ATTAENTE DE VALIDATION
            
            return response()->json($bookings,200);
        }
        else
            return response()->json(['message' => 'Une erreur est survenue aucours de l\'opération!'],403);
    }

    public function confirm(Request $request)
    {
        $booking=Booking::find($request->booking_id);
        
        if($booking->id==$request->booking_id)
        {
            if(auth()->user()->id==$booking->booking_user and $booking->booking_status=="Approved" )
            {
                $booking->booking_status="Confirmed";
                $booking->save();

                // Envoi de mail
                $bs=DB::table('bookings')
                ->join('cars','cars.id','=','bookings.booking_car')
                ->join('users','users.id','=','bookings.booking_user')
                ->select('bookings.*','cars.car_name','cars.car_reg_no','cars.car_exterior_img','cars.car_front_img','cars.car_rear_img','users.firstname',
                'users.lastname','users.city','users.type_identifier',
                'users.identifier','users.phone_number','users.email')                
                ->where('bookings.id', $booking->id)
                ->get();

                $b=$bs[0];
                //ENVOI DE MAIL
                $users=array();
                array_push($users,env('ADMIN_EMAIL'));
                array_push($users,env('LOGISTIQUE_EMAIL'));
                array_push($users,env('COMMERCIAL_EMAIL'));
                
                
                try{
                    Mail::to($users)->bcc($users)->queue(new ConfirmBooking($b));
                }
                // si le try ne marche pas > exception ici
                catch (Exception $e) {
                    return response()->json(['message' => 'La réservation a été confirmée avec succès! Mais une erreur est survenue lors de l\'envoi du mail!'],200);
                } 
                return response()->json(['message' => 'La réservation a été confirmée avec succès!'],200);
            }
            else
            {
                return response()->json(['message' => 'Accès non autorisé!'],403);
            }
        }
    }
    
    public function pay(Request $request)
    {
        $booking = Booking::find($request->booking_id);
        if($booking)
        {
            if($booking->booking_user==auth()->user()->id and ($booking->booking_status=="Approved" or $booking->booking_status=="Confirmed"))
            {
                $remaining=$booking->booking_amount;
                $payments = Payment::where([['payment_booking',$booking->id],['payment_status','Verified']])
                ->sum('payment_amount');

                $remaining-=$payments;
                return response()->json($remaining,200);
            }
            return response()->json(['message' => 'Impossible d\'accéder au paiement!'],403);
        }
        else
        return response()->json(['message' => 'Réservation inexistante!'],403);
    }
}
