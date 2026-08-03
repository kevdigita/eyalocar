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
        // ENREGISTREMENT DE L'IMAGE
    
            if($request->user_id=="")
            return response()->json(["Erreur dans le formulaire!"],200);
            else{

                // INSERTION PROPREMENT DIT
                $driver=new Driver();
                $driver->driver_lastname=$request->driver_lastname;
                $driver->driver_firstname=$request->driver_firstname;
                $driver->driver_type=$request->driver_type;
                $driver->driver_phone_number=$request->driver_phone_number;
                $driver->driver_email=$request->driver_email;
                $driver->driver_address=$request->driver_address;
                $driver->driver_city=$request->driver_city;
                $driver->driver_user=$request->user_id;
                
                
                // APPARTENANCE PAR CATEGORIES
                if($request->driver_cip!=null){
                $driver->driver_cip=getRandomString(30)."pic";
                }

                if($request->driver_photo!=null){
                    $driver->driver_photo="photo";
                }

                if($request->driver_permis!=null){
                $driver->driver_permis=getRandomString(30)."simrep";
                }
               // ENREGISTREMENT
                $driver->save();


          


                if($request->driver_photo!=null){
                    $file1='storage/app/public/Driver_'.$driver->id."photo.jpg";
                    $image_decode1 = base64_decode($request->driver_photo);
                     file_put_contents($file1, $image_decode1);

                }
    
                if($request->driver_cip!=null){
                     $file2='storage/app/public/Drivers'.$driver->driver_cip.".jpg";
                     $image_decode2 = base64_decode($request->driver_cip);
                      file_put_contents($file2, $image_decode2);

                }
                
                if($request->driver_permis!=null){
                     $file3='storage/app/public/Drivers'.$driver->driver_permis.".jpg";
                     $image_decode3 = base64_decode($request->driver_permis);
                     file_put_contents($file3, $image_decode3);

                }
            }
               
        return response()->json("OK");
    }
   
}
