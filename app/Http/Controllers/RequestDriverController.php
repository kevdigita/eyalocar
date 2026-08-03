<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\RequestDriver;
use App\Models\RRDriver;
use App\Models\Driver;

use App\Mail\RequestDriverMail;


class RequestDriverController extends Controller
{
    // LA FONCTION LISTE
    public function index()
    {
        $requestdrivers=DB::table('request_drivers')->leftJoin('users','users.id','=','request_drivers.user_id')
        ->orderby("created_at",'desc')
        ->select('request_drivers.*','users.firstname', 'users.lastname','users.email','users.phone_number','users.city','users.address')
        ->get();

        return view('pages.list-requestdrivers',['requestdrivers' => $requestdrivers]);
    } 

    public function list()
    {
        $requestdrivers=DB::table('request_drivers')->leftJoin('users','users.id','=','request_drivers.user_id')
        ->orderby("created_at",'desc')
        ->select('request_drivers.*','users.firstname',
        'users.lastname','users.email','users.phone_number','users.city','users.address')
        ->get();
    } 
    
    // LA FONCTION VIEW
    public function view(Request $request)
    {
        $requestdrivers=DB::table('request_drivers')->leftJoin('users','users.id','=','request_drivers.user_id')
        ->where('request_drivers.id','=',$request->request_id)
        ->select('request_drivers.*','users.firstname',
        'users.lastname','users.email','users.phone_number','users.city','users.address')
        ->get();

        if(count($requestdrivers)>0)
        {
            $rrdrivers = DB::table('r_r_drivers')->leftJoin('drivers','drivers.id','=','r_r_drivers.driver_id')
            ->where('r_r_drivers.request_id','=',$request->request_id)
            ->get();

            $drivers = DB::table('drivers')->where('driver_type','=',$requestdrivers[0]->permis)->get();

            return view('pages.view-requestdrivers',['requestdriver'=>$requestdrivers[0],'rrdrivers'=>$rrdrivers,'drivers'=>$drivers]);
        }
        else
        return view('pages.erreurs.404');
    } 
}
