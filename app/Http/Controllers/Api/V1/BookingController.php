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

use App\Models\Car;
use App\Models\User;
use App\Models\Booking;
use App\Models\Payment;

use App\Mail\BookingMail;
use App\Mail\ApproveBooking;
use App\Mail\ConfirmBooking;
use App\Mail\DisapproveBooking;


class BookingController extends Controller
{
    public function list(Request $request)
    {
        
        $bookings=DB::table('bookings')
        ->leftJoin('cars','cars.id','=','bookings.booking_car')
        ->leftJoin('categories','categories.id','=','cars.car_category')
        ->select('cars.car_name','cars.car_reg_no','categories.category_name','cars.car_features','cars.car_exterior_img','cars.car_status','bookings.*')
        ->where('bookings.booking_user', $request->user_id)
        ->orderBy('bookings.id', 'desc')
        ->get();

        return response()->json(['bookings' => $bookings]);
    }

    public function see(Request $request)
    {
        $booking=Booking::find($request->booking_id);

        if($booking)
        {
            if($request->user()->role=="staff" and $request->user()->id == $booking->booking_user)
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

                return response()->json(["data"=>['c' => $c]],200);
            }
            else
                return response()->json(['message' => 'Accès non autorisé!'],403);
        }
        return response()->json(['message' => 'Impossible de trouver la réservation!'],403);

    }

    public function add(Request $request)
    {
        $booking = new Booking();
        $car=Car::find($request->car_id);
 
        if($car->id==$request->car_id)
        {
            // VERIFICATION DU PROPRIETAIRE DU VEHICULE
            $user=User::find($car->car_owner);

           /* if($user->role=="admin")
            $booking->booking_status='Pending';
            else
            $booking->booking_status='Pending';*/
            $booking->booking_status='Approved';
            // FIN ET MISE A JOUR DU CONTEXTE

            $booking->booking_car=$car->id;
            $booking->booking_user=$request->user_id;
            $booking->booking_price=$car->car_price;
            $booking->booking_society=$request->booking_society;
            $booking->booking_phone_number=$request->booking_phone_number;
            $booking->booking_ifu=$request->booking_ifu;
            $booking->booking_circuit=$request->booking_circuit;
            $booking->booking_le=$request->booking_le;
            $booking->booking_ld=$request->booking_ld;
            $booking->booking_he=$request->booking_he;
            $booking->booking_de=date("Y/m/d");
            $booking->booking_dd=date("Y/m/d");

            $origin = date_create($request->booking_de);
            $target = date_create($request->booking_dd);
            $interval = date_diff($origin, $target);

            $booking->booking_days= intval($interval->format('%a'))+1;

            $booking->booking_date=date("Y/m/d");
            $booking->save();

            $bs=DB::table('bookings')
            ->join('cars','cars.id','=','bookings.booking_car')
            ->join('users','users.id','=','bookings.booking_user')
            ->join('categories','categories.id','=','cars.car_category')
            ->select('bookings.*','cars.car_name','cars.car_reg_no','cars.car_front_img','cars.car_rear_img','users.firstname',
            'users.lastname','users.city','users.type_identifier',
            'users.identifier','users.phone_number','users.email','categories.id as cat_id')       
            ->where('bookings.booking_user', $request->user_id)
                ->where('bookings.id', $booking->id)
                ->get();

            $b=$bs[0];
             //ENVOI DE MAIL
            $users=array();
            array_push($users,$request->email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('COMMERCIAL_EMAIL'));


           
 //return response()->json(['bookings' => "789"]);
            
                $bookings=DB::table('bookings')
                ->leftJoin('cars','cars.id','=','bookings.booking_car')
                ->leftJoin('categories','categories.id','=','cars.car_category')
                ->select('cars.car_name','cars.car_reg_no','categories.category_name','cars.car_features','cars.car_exterior_img','cars.car_status','bookings.*')
                ->where('bookings.booking_user', $request->user_id)
                ->orderBy('bookings.id', 'desc')
                ->get();
//categories.category_name
                /*  $bookings=DB::table('bookings')
                ->leftJoin('cars','cars.id','=','bookings.booking_car')
                ->select('cars.car_name','cars.car_reg_no','cars.car_status','bookings.*')
                ->where('cars.car_owner', $request->user_id)
               // ->orWhere('bookings.booking_user', Auth::user()->id)
                ->orderBy('bookings.id', 'desc')
                ->get();*/
          //return response()->json(['bookings' => "2525"]);
              
            try{
                //Mail::to($users)->bcc($users)->queue(new BookingMail($b));
                              
            }
            // si le try ne marche pas > exception ici
            catch (Exception $e) {
                return response()->json(["data"=>['bookings' => $bookings, 'message' => 'La réservation a été ajoutée avec succès! Mais une erreur est survenue lors de l\'envoi du mail!']],403);
            } 
            
            

            // VERIFICATION AVANT REETOUR DES PAGES SOIT DE PAIEMENT OU D4'ATTAENTE DE VALIDATION
            return response()->json(['bookings' => $bookings],200);
        }
        else
        {
            return response()->json(["data"=>['message' => 'Une erreur est survenue aucours de l\'opération!']],403);
        }

    }

    public function confirm(Request $request)
    {
        $booking=Booking::find($request->booking_id);
        
        if($booking->id==$request->booking_id)
        {
            if($request->user()->id==$booking->booking_user and $booking->booking_status=="Approved" )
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
                array_push($users,env('COMMERCIAL_EMAIL'));

                // RETOUR A LA LISTE DE RESERVATION

                    $bookings=DB::table('bookings')
                    ->leftJoin('cars','cars.id','=','bookings.booking_car')
                    ->select('cars.car_name','cars.car_reg_no','cars.car_status','bookings.*')
                    ->where('cars.car_owner', $request->user()->id)
                    ->orWhere('bookings.booking_user', $request->user()->id)
                    ->orderBy('bookings.id', 'desc')
                    ->get();
                
                
                try{
                    Mail::to($users)->bcc($users)->queue(new ConfirmBooking($b));
                }
                // si le try ne marche pas > exception ici
                catch (Exception $e) {
                    return response()->json(["data"=>['bookings' => $bookings, 'message' => 'La réservation a été confirmée avec succès! Mais une erreur est survenue lors de l\'envoi du mail!']],200);
                } 
                return response()->json(["data"=>['bookings' => $bookings,'message' => 'La réservation a été confirmée avec succès!']],200);
            }
            else
            {
                return response()->json(["data"=>['message' => 'Accès non autorisé!']],403);
            }
            

        }
    }
    
    public function pay(Request $request)
    {
        $booking = Booking::find($request->booking_id);
        if($booking)
        {
            if($booking->booking_user==$request->user()->id and ($booking->booking_status=="Approved" or $booking->booking_status=="Confirmed"))
            {
                $remaining=$booking->booking_amount;
                $payments = Payment::where([['payment_booking',$booking->id],['payment_status','Verified']])
                ->sum('payment_amount');

                $remaining-=$payments;
                return response()->json(["data"=>['booking' => $booking,'remaining' => $remaining]],200);
            }
            return response()->json(["data"=>['message' => 'Impossible d\'accéder au paiement!']],403);
        }
        else
        return response()->json(["data"=>['message' => 'Réservation inexistante!']],403);
    }
}
