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

use App\Models\Driver;

use App\Mail\DriverMail;

function getRandomString($n)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';

    for ($i = 0; $i < $n; $i++) {
        $index = mt_rand(0, strlen($characters) - 1);
        $randomString .= $characters[$index];
    }

    return $randomString;
}

class DriverController extends Controller
{
    public function add(Request $request)
    {
        try {
            // INSERTION PROPREMENT DIT
            $driver=new Driver();
            $driver->driver_lastname=$request->driver_lastname;
            $driver->driver_firstname=$request->driver_firstname;
            $driver->driver_type=$request->driver_type;
            $driver->driver_phone_number=$request->driver_phone_number;
            $driver->driver_email=$request->driver_email;
            $driver->driver_address=$request->driver_address;
            $driver->driver_city=$request->driver_city;
            $driver->driver_year=$request->driver_year;
            $driver->driver_user=auth()->user()->id;
            $driver->driver_cip=getRandomString(30)."pic";
            $driver->driver_photo="photo";
            $driver->driver_permis=getRandomString(30)."simrep";
            // ENREGISTREMENT
            $driver->save();

            
            if($request->driver_photo!=null)
                $path1=$request->file('driver_photo')->StoreAs('public/Driver_'.$driver->id,"photo.jpg");

            if($request->driver_cip!=null)
                $path2=$request->file('driver_cip')->StoreAs('public/Drivers',$driver->driver_cip.".jpg");
            
            if($request->driver_permis!=null)
            $path3=$request->file('driver_permis')->StoreAs('public/Drivers',$driver->driver_permis.".jpg");
        
        } 
        catch (Exception $e) {
            return response("Erreur lors de l'envoi du  mail".$e,200);
        }       
              
        return response()->json(['message'=>"Le conducteur a été ajouté avec succès!"],200);
    }
}
