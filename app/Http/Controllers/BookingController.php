<?php

namespace App\Http\Controllers;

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
use App\Mail\RemindPaymentMail;
use App\Mail\ApproveBooking;
use App\Mail\ConfirmBooking;
use App\Mail\DisapproveBooking;


class BookingController extends Controller
{
    // RECUPERER LA LISTE DES RESERVATION NOUVELLLE VERSION
    public function list()
    {
            if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
            {
                $bookings = DB::table('bookings')
                ->join('cars', 'cars.id', '=', 'bookings.booking_car')
                ->leftJoin('categories','categories.id','=','cars.car_category')
                ->join('users', 'users.id', '=', 'bookings.booking_user')
                ->leftJoin('payments', function ($join) {
                    $join->on('payments.payment_booking', '=', 'bookings.id')
                        ->where('payments.payment_status', '=', 'Verified'); // Filter payments by status
                })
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
            }
            else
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
            }
            

            return view('pages.list-bookings',['bookings' => $bookings]);
    }

    // VOIR UNE RESERVATION
    public function see(Request $request)
    {
        $booking=Booking::find($request->booking_id);

        if($booking)
        {
            if(Auth::user()->role=="staff" and Auth::user()->id == $booking->booking_user)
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

                return view('pages.see-bookings',['c' => $c]);
            }
            else if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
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

                $cars=DB::table('cars')
                ->join('categories','categories.id','=','cars.car_category')
                ->join('users','users.id','=','cars.car_owner')
                ->where([['cars.car_status','Available'],['categories.id',$c->car_category]])
                ->orWhere([['cars.car_status','Hired'],['categories.id',$c->car_category]])
                ->select('cars.*','categories.category_name','users.lastname','users.firstname','users.phone_number','users.email','users.type_identifier','users.identifier')
                ->orderBy('cars.car_status','asc')
                ->get(); 

                return view('pages.see-bookings',['c' => $c,'cars' => $cars]);       
            }
            else
                return abort(404);
        }
    }

    // AJOUT DE RESERVATION
    public function add(Request $request)
    {
        $booking = new Booking();
        
        $car=Car::find($request->car_id);

        if($car->id==$request->car_id)
        {
            // VERIFICATION DU PROPRIETAIRE DU VEHICULE
            $user=User::find($car->car_owner);

            if($user->role=="admin" or $user->role=="commercial")
            $booking->booking_status='Pending';
            else
            $booking->booking_status='Pending';

            // FIN ET MISE A JOUR DU CONTEXTE

            $booking->booking_car=$car->id;
            $booking->booking_user=Auth::user()->id;
            $booking->booking_price=$car->car_price;
            $booking->booking_society=$request->booking_society;
            $booking->booking_phone_number=$request->booking_phone_number;
            $booking->booking_ifu=$request->booking_ifu;
            $booking->booking_circuit=$request->booking_circuit;
            $booking->booking_le=$request->booking_le;
            $booking->booking_ld=$request->booking_ld;
            $booking->booking_he=$request->booking_he;
            $booking->booking_de=$request->booking_de;
            $booking->booking_dd=$request->booking_dd;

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
            ->select('bookings.*','cars.car_name','cars.car_reg_no','cars.car_exterior_img','cars.car_front_img','cars.car_rear_img','users.firstname',
            'users.lastname','users.city','users.type_identifier',
            'users.identifier','users.phone_number','users.email','categories.id as cat_id')                
            ->where('bookings.booking_user', Auth::user()->id)
                ->where('bookings.id', $booking->id)
                ->get();

            $b=$bs[0];
             //ENVOI DE MAIL
            $users=array();
            array_push($users,Auth::user()->email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('COMMERCIAL_EMAIL'));

            
            

            if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
            {
                $bookings=DB::table('bookings')
                ->leftJoin('cars','cars.id','=','bookings.booking_car')
                ->select('cars.car_name','cars.car_reg_no','cars.car_status','bookings.*')
                ->orderBy('bookings.id', 'desc')
                ->get();
            }
            elseif(Auth::user()->role=="staff")
            {
                $bookings=DB::table('bookings')
                ->leftJoin('cars','cars.id','=','bookings.booking_car')
                ->select('cars.car_name','cars.car_reg_no','cars.car_status','bookings.*')
                ->where('cars.car_owner', Auth::user()->id)
                ->orWhere('bookings.booking_user', Auth::user()->id)
                ->orderBy('bookings.id', 'desc')
                ->get();
            }
            else
            {
                $bookings=DB::table('bookings')
                ->leftJoin('cars','cars.id','=','bookings.booking_car')
                ->select('cars.car_name','cars.car_reg_no','cars.car_status','bookings.*')
                ->where('bookings.booking_user', Auth::user()->id)
                ->orderBy('bookings.id', 'desc')
                ->get();
            }
            
            try{
                Mail::to($users)->bcc($users)->queue(new BookingMail($b));
            }
            // si le try ne marche pas > exception ici
            catch (Exception $e) {
                return view('pages.list-bookings',['bookings' => $bookings, 'err' => 'La réservation a été ajoutée avec succès! Mais une erreur est survenue lors de l\'envoi du mail!']);
            } 
            
            

            // VERIFICATION AVANT REETOUR DES PAGES SOIT DE PAIEMENT OU D4'ATTAENTE DE VALIDATION
            if($user->role=="admin" or $user->role=="commercial")
            {
            return view('pages.list-bookings',['bookings' => $bookings, 'success' => 'La réservation a été ajoutée avec succès!']);
            }
            else
            return view('pages.list-bookings',['bookings' => $bookings, 'success' => 'La réservation a été ajoutée avec succès!']);
        }
        else
        {
            return abort(404);
        }

    }

    // APPROUVER UNE RESERVATION
    public function approve(Request $request)
    {
        $booking=Booking::find($request->booking_id);

        if($booking->id==$request->booking_id)
        {
            if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
            {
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
                 
                return view('pages.form-amount',['booking' => $b]);
            }
            else
            {
                return abort(404);
            }
            

        }
    }

    // AJOUTER UN  MONTANT  A LA RSERVATion
    public function addamount(Request $request)
    {
        $booking=Booking::find($request->booking_id);
        

        if($booking->id==$request->booking_id)
        {
            if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
            {
                $booking->booking_status="Approved";
                $booking->booking_amount=intval($request->booking_amount);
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
                array_push($users,$b->email);

                // RETOUR A LA LISTE DE RESERVATION

                if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                {
                    $bookings = DB::table('bookings')
                    ->join('cars', 'cars.id', '=', 'bookings.booking_car')
                    ->leftJoin('categories','categories.id','=','cars.car_category')
                    ->join('users', 'users.id', '=', 'bookings.booking_user')
                    ->leftJoin('payments', function ($join) {
                        $join->on('payments.payment_booking', '=', 'bookings.id')
                            ->where('payments.payment_status', '=', 'Verified'); // Filter payments by status
                    })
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
                }
                else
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
                }
                
                try{
                    Mail::to($users)->bcc($users)->queue(new ApproveBooking($b));
                }
                // si le try ne marche pas > exception ici
                catch (Exception $e) {
                    return view('pages.list-bookings',['bookings' => $bookings, 'err' => 'La réservation a été approuvée avec succès! Mais une erreur est survenue lors de l\'envoi du mail!']);
                } 
                

                return view('pages.list-bookings',['bookings' => $bookings]);
            }
            else
            {
                return abort(404);
            }
            

        }
    }

    // CONFIRMATION DU  PAIEMENT
    public function confirm(Request $request)
    {
        $booking=Booking::find($request->booking_id);
        
        if($booking->id==$request->booking_id)
        {
            if(Auth::user()->id==$booking->booking_user and $booking->booking_status=="Approved" )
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

                if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                {
                    $bookings = DB::table('bookings')
                    ->join('cars', 'cars.id', '=', 'bookings.booking_car')
                    ->leftJoin('categories','categories.id','=','cars.car_category')
                    ->join('users', 'users.id', '=', 'bookings.booking_user')
                    ->leftJoin('payments', function ($join) {
                        $join->on('payments.payment_booking', '=', 'bookings.id')
                            ->where('payments.payment_status', '=', 'Verified'); // Filter payments by status
                    })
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
                }
                else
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
                }
                
                try{
                    Mail::to($users)->bcc($users)->queue(new ConfirmBooking($b));
                }
                // si le try ne marche pas > exception ici
                catch (Exception $e) {
                    return view('pages.list-bookings',['bookings' => $bookings, 'err' => 'La réservation a été confirmée avec succès! Mais une erreur est survenue lors de l\'envoi du mail!']);
                } 
                return view('pages.list-bookings',['bookings' => $bookings]);
            }
            else
            {
                return abort(404);
            }
            

        }
    }
    
    // NON CONFIRMATION DU  PAIEMENT 
    public function disapprove(Request $request)
    {
        $booking=Booking::find($request->booking_id);

        if($booking->id==$request->booking_id)
        {
            if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
            {
                $booking->booking_status="Disapproved";
                $booking->save();

                // Envoi de mail
                $bs=DB::table('bookings')
                ->join('cars','cars.id','=','bookings.booking_car')
                ->join('users','users.id','=','bookings.booking_user')
                ->join('categories','categories.id','=','cars.car_category')
                ->select('bookings.*','cars.car_name','cars.car_category','cars.car_reg_no','cars.car_exterior_img','cars.car_front_img','cars.car_rear_img','users.firstname',
                'users.lastname','users.city','users.type_identifier',
                'users.identifier','users.phone_number','users.email', 'categories.id as cat_id')                
                ->where('bookings.id', $booking->id)
                ->get();

                $b=$bs[0];
                //ENVOI DE MAIL
                $users=array();
                array_push($users,$b->email);

                // RETOUR A LA LISTE DE RESERVATION
                if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                {
                    $bookings = DB::table('bookings')
                    ->join('cars', 'cars.id', '=', 'bookings.booking_car')
                    ->leftJoin('categories','categories.id','=','cars.car_category')
                    ->join('users', 'users.id', '=', 'bookings.booking_user')
                    ->leftJoin('payments', function ($join) {
                        $join->on('payments.payment_booking', '=', 'bookings.id')
                            ->where('payments.payment_status', '=', 'Verified'); // Filter payments by status
                    })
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
                }
                else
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
                }
                
                try{
                    Mail::to($users)->bcc($users)->queue(new DisapproveBooking($b));
                }
                // si le try ne marche pas > exception ici
                catch (Exception $e) {
                    return view('pages.list-bookings',['bookings' => $bookings, 'err' => 'La réservation a été rejetée avec succès! Mais une erreur est survenue lors de l\'envoi du mail!']);
                } 

                return view('pages.list-bookings',['bookings' => $bookings]);
            }
            else
            {
                return abort(404);
            }
        }
    }

    // PAYE
    public function pay(Request $request)
    {
        $booking = Booking::find($request->booking_id);
        if($booking)
        {
            if($booking->booking_user==Auth::user()->id and ($booking->booking_status=="Approved" or $booking->booking_status=="Confirmed"))
            {
                $remaining=$booking->booking_amount;
                $payments = Payment::where([['payment_booking',$booking->id],['payment_status','Verified']])
                ->sum('payment_amount');

                $remaining-=$payments;
                return view('pages.form-payments',['booking' => $booking,'remaining' => $remaining]);
            }
            return abort(404);
        }
        else
        return abort(404);
    }

    // RAppel  de paiement 
    public function remind(Request $request)
    {
        $booking=Booking::find($request->booking_id);
        if($booking->id==$request->booking_id)
        {
            if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
            {
                // Envoi de mail
                $bs = DB::table('bookings')
                ->join('cars', 'cars.id', '=', 'bookings.booking_car')
                ->leftJoin('categories','categories.id','=','cars.car_category')
                ->join('users', 'users.id', '=', 'bookings.booking_user')
                ->leftJoin('payments', function ($join) {
                    $join->on('payments.payment_booking', '=', 'bookings.id')
                        ->where('payments.payment_status', '=', 'Verified'); // Filter payments by status
                })
                ->select('cars.car_name','cars.car_reg_no','users.email',
                'categories.category_name',
                'cars.car_features','cars.car_exterior_img',
                'cars.car_status','bookings.*',
                DB::raw('COALESCE(SUM(payments.payment_amount), 0) AS total_payments'), // Calculate total payments
                DB::raw('bookings.booking_amount - COALESCE(SUM(payments.payment_amount), 0) AS remaining_amount') // Calculate remaining amount
                )
                ->groupBy('bookings.id','bookings.booking_car','users.email'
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
                ->where('bookings.id', $booking->id)
                ->get();

                $b=$bs[0];
                //ENVOI DE MAIL
                $users=array();
                array_push($users,$b->email);

                // RETOUR A LA LISTE DE RESERVATION
                if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
                {
                    $bookings = DB::table('bookings')
                    ->join('cars', 'cars.id', '=', 'bookings.booking_car')
                    ->leftJoin('categories','categories.id','=','cars.car_category')
                    ->join('users', 'users.id', '=', 'bookings.booking_user')
                    ->leftJoin('payments', function ($join) {
                        $join->on('payments.payment_booking', '=', 'bookings.id')
                            ->where('payments.payment_status', '=', 'Verified'); // Filter payments by status
                    })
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
                }
                else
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
                }
                
                try{
                    Mail::to($users)->bcc($users)->queue(new RemindPaymentMail($b));
                }
                // si le try ne marche pas > exception ici
                catch (Exception $e) {
                    return view('pages.list-bookings',['bookings' => $bookings, 'err' => 'Le rappel a été envoyé avec succès!']);
                } 

                return view('pages.list-bookings',['bookings' => $bookings, 'success' => 'Le rappel de paiement a été envoyé avec succès!']);
            }
            else
            {
                return abort(404);
            }
            

        }
    }
}
