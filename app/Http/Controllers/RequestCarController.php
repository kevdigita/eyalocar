<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\RequestCar;
use App\Models\RRCar;
use App\Models\Car;

use App\Mail\RequestCarMail;


class RequestCarController extends Controller
{
    // LA FONCTION LISTE
    public function index()
    {
        $requestcars=DB::table('request_cars')->leftJoin('categories','categories.id','=','request_cars.category_id')
        ->leftJoin('users','users.id','=','request_cars.user_id')
        ->orderby("created_at",'desc')
        ->select('request_cars.*','categories.category_name','users.firstname', 'users.lastname','users.email','users.phone_number','users.city','users.address')
        ->get();

        return view('pages.list-requestcars',['requestcars' => $requestcars]);
    } 

    public function list()
    {
        $requestcars=DB::table('request_cars')->leftJoin('categories','categories.id','=','request_cars.category_id')
        ->leftJoin('users','users.id','=','request_cars.user_id')
        ->orderby("created_at",'desc')
        ->select('request_cars.*','categories.category_name','users.firstname',
        'users.lastname','users.email','users.phone_number','users.city','users.address')
        ->get();
    } 
    
    // LA FONCTION VIEW
    public function view(Request $request)
    {
        $requestcars=DB::table('request_cars')->leftJoin('categories','categories.id','=','request_cars.category_id')
        ->leftJoin('users','users.id','=','request_cars.user_id')
        ->where('request_cars.id','=',$request->request_id)
        ->orderby("created_at",'desc')
        ->select('request_cars.*','categories.category_name','users.firstname',
        'users.lastname','users.email','users.phone_number','users.city','users.address')
        ->get();

        if(count($requestcars)>0)
        {
            $rrcars = DB::table('r_r_cars')
            ->leftJoin('cars','cars.id','=','r_r_cars.car_id')
            ->join('categories','categories.id','=','cars.car_category')
            ->join('users','users.id','=','cars.car_owner')
            ->where('r_r_cars.request_id','=',$request->request_id)
            ->select('r_r_cars.*','categories.category_name','cars.car_reg_no','cars.car_year','cars.id as car_id','cars.car_exterior_img','cars.car_price','cars.car_name','users.lastname','users.firstname','users.phone_number','users.email','users.type_identifier','users.identifier')
            ->get();

            $cars=DB::table('cars')
                ->join('categories','categories.id','=','cars.car_category')
                ->join('users','users.id','=','cars.car_owner')
                ->where([['cars.car_status','Available'],['categories.id',$requestcars[0]->category_id]])
                ->orWhere([['cars.car_status','Hired'],['categories.id',$requestcars[0]->category_id]])
                ->select('cars.*','categories.category_name','users.lastname','users.firstname','users.phone_number','users.email','users.type_identifier','users.identifier')
                ->orderBy('cars.car_status', 'asc')
                ->get();

            //$cars = Car::where('car_category','=',$requestcars[0]->category_id)->get();

            return view('pages.view-requestcars',['requestcar'=>$requestcars[0],'rrcars'=>$rrcars,'cars'=>$cars]);
        }
        else
        return view('pages.erreurs.404');
    } 
}
