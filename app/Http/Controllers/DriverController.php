<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Driver;

use App\Mail\DriverMail;
use App\Mail\PublishDriver;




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
    public function list()
    {
        if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
        {
            $drivers=DB::table('drivers')
            ->where('drivers.driver_status','!=','Deleted')
            ->orderBy('drivers.id', 'desc')
            ->get();
            return view('pages.list-drivers',['drivers' => $drivers]);
        }
        else{
            return redirect('/dashboard');
        }
    }

    public function form()
    {
        if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
        {
            if(!Auth::user()->identifier or !Auth::user()->firstname or !Auth::user()->lastname or !Auth::user()->phone_number or !Auth::user()->city )
                return view('pages.user-profile',['err' => 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme']);
            else
                return view('pages.form-drivers');
        }
        else
        return back();
    }

    public function add(Request $request)
    {
        // ENREGISTREMENT DE L'IMAGE
        $validator = Validator::make($request->all(),[

            'driver_permis' =>'image|max:5124',
            'driver_cip' =>'image|max:5124',
            'driver_photo' =>'image|max:5124',
            
            
            ]);
            if($validator->fails() or (Auth::user()->role!="admin" and Auth::user()->role!="logistique"))
            return back();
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
                $driver->driver_year=$request->driver_year;

                $driver->driver_user=Auth::user()->id;
                
                
                //GENERATEUR DE NOM DES IMAGES
            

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
                
                //var_dump($driver);die();

               // ENREGISTREMENT
                $driver->save();


                

                if($request->driver_cip!=null){
                    $path2=$request->file('driver_cip')->StoreAs('public/Drivers',$driver->driver_cip.".jpg");
                }

                if($request->driver_photo!=null){
                    $path3=$request->file('driver_photo')->StoreAs('public/Driver_'.$driver->id,"photo.jpg");
                }

                if($request->driver_permis!=null){
                $path4=$request->file('driver_permis')->StoreAs('public/Drivers',$driver->driver_permis.".jpg");
                }


                $drivers=DB::table('drivers')
                ->where('driver_user', Auth::user()->id)
                ->where('id', $driver->id)
                ->get();

                $c=$drivers[0];

                 // EN VOID  E MAIL
                $users=array();
                array_push($users,Auth::user()->email);
                array_push($users,$c->driver_email);
                array_push($users,env('ADMIN_EMAIL'));
                array_push($users,env('LOGISTIQUE_EMAIL'));
            }
            
            if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
            {
                $drivers=DB::table('drivers')
                ->where('drivers.driver_status','!=','Deleted')
                ->orderBy('drivers.id', 'desc')
                ->get();
            }
            else{
                $drivers=DB::table('drivers')
                ->where('driver_status','!=','Deleted')
                ->where('driver_user',Auth::user()->id)
                ->orderBy('id', 'desc')
                ->get();
            }
       
            try{
                Mail::to($users)->bcc($users)->queue(new DriverMail($c));
            }
            // si le try ne marche pas > exception ici
            catch (Exception $e) {
                return view('pages.list-drivers',['drivers' => $drivers, 'err' => 'Le conducteur a été ajouté avec succès!\n Mais impossible d\'envoyer le mail!']);
            }    
        return view('pages.list-drivers',['drivers' => $drivers,'success' => 'Le conducteur a été ajouté avec succès!']);
    }

    public function edit(Request $request)
    {

        $drivers=DB::table('drivers')
            ->where('drivers.id', $request->driver_id)
            ->get();

            
        $c=array();

        if(count($drivers)>0)
        {
            $c=$drivers[0];
            // VERIFICATION DU STATUT DU VEHICULE AVANT AFFICHAGE
            if(($c->driver_user==auth()->user()->id) or auth()->user()->role=="admin" or Auth::user()->role=="logistique")
                return view('pages.edit-drivers',['c' => $c]);
            else
            return back();
        }
        else
            return back();

    }

    public function update(Request $request)
    {
        // ENREGISTREMENT DE L'IMAGE
        $validator = Validator::make($request->all(),[

            'driver_permis' =>'image|max:5124',
            'driver_cip' =>'image|max:5124',
            'driver_photo' =>'image|max:5124',
            ]);

            $driver=Driver::find($request->id);
            $c=$driver;

            //var_dump($c);die();

            if($validator->fails() or (($c->driver_user!=auth()->user()->id) and auth()->user()->role!="admin" and Auth::user()->role!="logistique"))
            return back();
            else{

                // INSERTION PROPREMENT DIT
                $driver=Driver::find($request->id);
                $driver->driver_lastname=$request->driver_lastname;
                $driver->driver_firstname=$request->driver_firstname;
                $driver->driver_type=$request->driver_type;
                $driver->driver_phone_number=$request->driver_phone_number;
                $driver->driver_email=$request->driver_email;
                $driver->driver_address=$request->driver_address;
                $driver->driver_city=$request->driver_city;
                $driver->driver_year=$request->driver_year;

                

                // APPARTENANCE PAR CATEGORIES
                if($request->driver_cip!=null){
                $driver->driver_cip=getRandomString(30)."pic";
                ;
                }

                if($request->driver_photo!=null){
                    $driver->driver_photo="photo";
                }

                if($request->driver_permis!=null){
                $driver->driver_permis=getRandomString(30)."simrep";
                }
                
               // ENREGISTREMENT
                $driver->save();
                

                if($request->driver_cip!=null){
                    $path2=$request->file('driver_cip')->StoreAs('public/Drivers',$driver->driver_cip.".jpg");
                }

                if($request->driver_photo!=null){
                    $path3=$request->file('driver_photo')->StoreAs('public/Driver_'.$driver->id,"photo.jpg");
                }

                if($request->driver_permis!=null){
                $path4=$request->file('driver_permis')->StoreAs('public/Drivers',$driver->driver_permis.".jpg");
                }


                $drivers=DB::table('drivers')
                ->where('driver_user', Auth::user()->id)
                ->where('id', $driver->id)
                ->get();

                $c=$drivers[0];
            }
            
            if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
            {
                $drivers=DB::table('drivers')
                ->where('drivers.driver_status','!=','Deleted')
                ->orderBy('drivers.id', 'desc')
                ->get();
            }
            else{
                $drivers=DB::table('drivers')
                ->where('driver_status','!=','Deleted')
                ->where('driver_user',Auth::user()->id)
                ->orderBy('id', 'desc')
                ->get();
            }  
            return view('pages.list-drivers',['drivers' => $drivers,'success' => 'Le conducteur a été mis à jour avec succès!']);
    }

    public function delete(Request $request)
    {
        $driver=Driver::find($request->id);
        if((Auth::user()->role=="admin" or Auth::user()->role=="logistique") and $driver)
        {
            $driver->driver_status="Deleted";
            $driver->save();

            if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
            {
                $drivers=DB::table('drivers')
                ->where('drivers.driver_status','!=','Deleted')
                ->orderBy('drivers.id', 'desc')
                ->get();
            }
            else{
                $drivers=DB::table('drivers')
                ->where('driver_status','!=','Deleted')
                ->where('driver_user',Auth::user()->id)
                ->orderBy('id', 'desc')
                ->get();
            }
            return view('pages.list-drivers',['drivers' => $drivers,'success' => 'Le conducteur a été supprimé avec succès!']);
        }
        else
            return redirect('/list-drivers');
    }

    public function publish(Request $request)
    {
        $driver=Driver::find($request->id);
        if((Auth::user()->role=="admin" or Auth::user()->role=="logistique") and $driver)
        {
            $driver->driver_status="Published";
            $driver->save();

            // EN VOID  E MAIL
            $users=array();
            array_push($users,Auth::user()->email);
            array_push($users,$driver->driver_email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('LOGISTIQUE_EMAIL'));

            

            $drivers=DB::table('drivers')
            ->where('drivers.driver_status','!=','Deleted')
            ->orderBy('drivers.id', 'desc')
            ->get();
            
            try{
                Mail::to($users)->bcc($users)->queue(new PublishDriver($driver));
            }
            // si le try ne marche pas > exception ici
            catch (Exception $e) {
                return view('pages.list-drivers',['drivers' => $drivers, 'err' => 'Le conducteur a été ajouté avec succès!\n Mais impossible d\'envoyer le mail!']);
            }
            
            return view('pages.list-drivers',['drivers' => $drivers,'success' => 'Le conducteur a été publié avec succès!']);
        }
        else
            return redirect('/list-drivers');
    }
}
