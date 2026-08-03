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
use App\Models\Car;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RRDriver;
use App\Models\RRCar;
use App\Models\RequestDriver;
use App\Models\RequestCar;
use App\Models\User;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Guide;
use App\Models\RRGuide;
use App\Models\RequestGuide;


use App\Mail\DriverMail;
use App\Mail\BookingMail;
use App\Mail\PaymentMail;
use App\Mail\CarMail;
use App\Mail\PublishDriver;
use App\Mail\RequestDriverMail;
use App\Mail\RequestCarMail;
use App\Mail\GuideMail;
use App\Mail\RequestGuideMail;


if (!function_exists('getRandomString')) {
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
}



class EyalocarController extends Controller
{

    // Formulaire d'ajout de conducteurs
    public function formulaire_conducteur()
    {
        if(Auth::user()->role=="staff")
        {
            if(!Auth::user()->identifier or !Auth::user()->firstname or !Auth::user()->lastname or !Auth::user()->phone_number or !Auth::user()->city )
                return view('pages.user-profile',['err' => 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme']);
            else
                return view('rechercher_conducteur');
        }
        else
        return back();
    }


    // LA FONCTION POUR L'AJOUT DE CONDUCTEUR
    public function ajouter_conducteur(Request $request)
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
            return view('rechercher_conducteur',['err' => 'Le conducteur a été enregistré! Mais une erreur est survenue lors de l\'envoi du mail!']);
        }
        return view('rechercher_conducteur',['success' => 'Le conducteur a été enregistré avec succès!']);
    }

    // Formulaire de demande de conducteurs
    public function formulaire_rconducteur()
    {
        if(Auth::user()->role=="staff")
        {
            if(!Auth::user()->identifier or !Auth::user()->firstname or !Auth::user()->lastname or !Auth::user()->phone_number or !Auth::user()->city )
                return view('pages.user-profile',['err' => 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme']);
            else
                return view('rechercher_conducteur');
        }
        else
        return back();
    }

    // RECHERCHE DE CONDUCTEUR
    public function rechercher_conducteur(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'tranche_age' => 'required',
            'permis' => 'required']
        );
        if($validator->fails())
        {
            return back();
        }


        // INSERTION PROPREMENT DIT
        $requestdriver=new RequestDriver();
        $requestdriver->permis=$request->permis;
        $requestdriver->user_id=auth()->user()->id;
        $requestdriver->tranche_age=$request->tranche_age;
        // ENREGISTREMENT
        if($requestdriver->save())
        {
            // RECHERCHE DE L'INFORMATION
            $requestdrivers=DB::table('request_drivers')->leftJoin('users','users.id','=','request_drivers.user_id')
            ->where('request_drivers.id','=',$requestdriver->id)
            ->orderby("created_at",'desc')
            ->select('request_drivers.*','users.firstname', 'users.lastname','users.email','users.phone_number','users.city','users.address')
            ->get();

            $r=$requestdrivers[0];

            //var_dump($r);die();
            // ENVOI DE MAIL
            $users=array();
            array_push($users,$r->email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('LOGISTIQUE_EMAIL'));
            array_push($users,env('COMMERCIAL_EMAIL'));

            try{
                Mail::to($users)->bcc($users)->queue(new RequestDriverMail($r));
            }
            // si le try ne marche pas > exception ici
            catch (Exception $e) {
                return response()->json($bookings,403);
            }
        }

        // ENVOI DE NOTIFICATION
        $user=User::find($requestdriver->user_id);
        $user1=User::find(1);
        $user2=User::find(66);
        $user3=User::find(67);
        // Envoi de notification
        $token1 = $user1->device_token;
        $token2 = $user2->device_token;
        $token3 = $user3->device_token;
        $tokens=[];

        // FONCTION POUR LE TRI AVANT AJOUT
        if($token1)
        $tokens[]=$token1;

        if($token2)
        $tokens[]=$token2;

        if($token3)
        $tokens[]=$token3;

        //var_dump($tokens);die();


        $from = env('FCM_SERVER_KEY');
        $msg = array
              (
                'body'  => "Merci de traiter cette demande de conducteur!",
                'title' => "Demande de conducteur de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
                'sound' => 'mySound',/*Default sound*/
                'click_action'  => 'https://otrade-company.com/view-requestdrivers?request_id='.$requestdriver->id
              );

        $fields = array
                (
                    'registration_ids'        => $tokens,
                    'notification'  => $msg,
                    'data'  => $msg
                );

        $headers = array
                (
                    'Authorization: key=' . $from,
                    'Content-Type: application/json'
                );
        //#Send Reponse To FireBase Server
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, true );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
        $result = curl_exec($ch );
        //dd($result);
        curl_close( $ch );

        return view('rechercher_conducteur',['success' => 'La recherche a été enregistrée avec succès!']);
    }

    // Champs texte multi-valeurs (langues, spécialités, services) envoyés en liste séparée par des virgules
    private function toArrayGuide($value)
    {
        if(is_array($value))
            return array_values(array_filter(array_map('trim', $value)));

        if($value===null or $value==="")
            return [];

        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }

    // Champs numériques nullable : évite d'insérer une chaîne vide dans une colonne int/decimal (erreur SQL en mode strict)
    private function toNullableNumberGuide($value)
    {
        return ($value === null or $value === '') ? null : $value;
    }

    // Formulaire d'ajout de guide
    public function formulaire_guide()
    {
        if(Auth::user()->role=="staff")
        {
            if(!Auth::user()->identifier or !Auth::user()->firstname or !Auth::user()->lastname or !Auth::user()->phone_number or !Auth::user()->city )
                return view('pages.user-profile',['err' => 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme']);
            else
                return view('guide');
        }
        else
        return back();
    }

    // LA FONCTION POUR L'AJOUT DE GUIDE
    public function ajouter_guide(Request $request)
    {
        try {
            $guide=new Guide();
            $guide->guide_lastname=$request->guide_lastname;
            $guide->guide_firstname=$request->guide_firstname;
            $guide->guide_gender=$request->guide_gender;
            $guide->guide_age=$this->toNullableNumberGuide($request->guide_age);
            $guide->guide_nationality=$request->guide_nationality;
            $guide->guide_country=$request->guide_country;
            $guide->guide_email=$request->guide_email;
            $guide->guide_whatsapp=$request->guide_whatsapp;
            $guide->guide_languages=$this->toArrayGuide($request->guide_languages);
            $guide->guide_bio=$request->guide_bio;
            $guide->guide_experience_years=$this->toNullableNumberGuide($request->guide_experience_years);
            $guide->guide_specialties=$this->toArrayGuide($request->guide_specialties);
            $guide->guide_has_certification=$request->has('guide_has_certification');
            $guide->guide_cities=$this->toArrayGuide($request->guide_cities);
            $guide->guide_tourist_sites=$this->toArrayGuide($request->guide_tourist_sites);
            $guide->guide_services=$this->toArrayGuide($request->guide_services);
            $guide->guide_rate=$this->toNullableNumberGuide($request->guide_rate);
            $guide->guide_availability=$request->guide_availability;
            $guide->guide_user=auth()->user()->id;

            if($request->guide_certification_file!=null){
                $guide->guide_certification_file=getRandomString(30)."cert";
            }

            if($request->guide_photo!=null){
                $guide->guide_photo="photo";
            }

            $guide->save();

            if($request->guide_certification_file!=null)
                $request->file('guide_certification_file')->StoreAs('public/Guides',$guide->guide_certification_file.".jpg");

            if($request->guide_photo!=null)
                $request->file('guide_photo')->StoreAs('public/Guide_'.$guide->id,"photo.jpg");

        }
        catch (\Exception $e) {
            return view('guide',['err' => 'Le guide a été enregistré! Mais une erreur est survenue lors de l\'envoi du mail!']);
        }
        return view('guide',['success' => 'Le guide a été enregistré avec succès! Votre profil sera visible après validation par un administrateur.']);
    }

    // Formulaire de demande de guide
    public function formulaire_rguide()
    {
        if(Auth::user()->role=="staff")
        {
            if(!Auth::user()->identifier or !Auth::user()->firstname or !Auth::user()->lastname or !Auth::user()->phone_number or !Auth::user()->city )
                return view('pages.user-profile',['err' => 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme']);
            else
                return view('guide');
        }
        else
        return back();
    }

    // RECHERCHE DE GUIDE
    public function rechercher_guide(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'country' => 'required']
        );
        if($validator->fails())
        {
            return back();
        }

        $requestguide=new RequestGuide();
        $requestguide->user_id=auth()->user()->id;
        $requestguide->country=$request->country;
        $requestguide->city=$request->city;
        $requestguide->tourist_site=$request->tourist_site;
        $requestguide->language=$request->language;
        $requestguide->guide_nationality=$request->guide_nationality;
        $requestguide->service_type=$request->service_type;
        $requestguide->experience_min=$this->toNullableNumberGuide($request->experience_min);

        if($requestguide->save())
        {
            $requestguides=DB::table('request_guides')->leftJoin('users','users.id','=','request_guides.user_id')
            ->where('request_guides.id','=',$requestguide->id)
            ->orderby("created_at",'desc')
            ->select('request_guides.*','users.firstname', 'users.lastname','users.email','users.phone_number','users.city','users.address')
            ->get();

            $r=$requestguides[0];

            $users=array();
            array_push($users,$r->email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('LOGISTIQUE_EMAIL'));
            array_push($users,env('COMMERCIAL_EMAIL'));

            try{
                Mail::to($users)->bcc($users)->queue(new RequestGuideMail($r));
            }
            catch (\Exception $e) {
                return view('guide',['err' => 'La recherche a été enregistrée! Mais une erreur est survenue lors de l\'envoi du mail!']);
            }
        }

        // ENVOI DE NOTIFICATION
        $user=User::find($requestguide->user_id);
        $user1=User::find(1);
        $user2=User::find(66);
        $user3=User::find(67);
        $token1 = $user1->device_token;
        $token2 = $user2->device_token;
        $token3 = $user3->device_token;
        $tokens=[];

        if($token1)
        $tokens[]=$token1;

        if($token2)
        $tokens[]=$token2;

        if($token3)
        $tokens[]=$token3;

        $from = env('FCM_SERVER_KEY');
        $msg = array
              (
                'body'  => "Merci de traiter cette demande de guide!",
                'title' => "Demande de guide de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",
                'sound' => 'mySound',
                'click_action'  => 'https://otrade-company.com/view-requestguides?request_id='.$requestguide->id
              );

        $fields = array
                (
                    'registration_ids'        => $tokens,
                    'notification'  => $msg,
                    'data'  => $msg
                );

        $headers = array
                (
                    'Authorization: key=' . $from,
                    'Content-Type: application/json'
                );
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, true );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
        $result = curl_exec($ch );
        curl_close( $ch );

        return view('guide',['success' => 'La recherche a été enregistrée avec succès!']);
    }

    // Formulaire de demande de voiture
    public function formulaire_rvoiture()
    {
        if(Auth::user()->role=="staff")
        {
            if(!Auth::user()->identifier or !Auth::user()->firstname or !Auth::user()->lastname or !Auth::user()->phone_number or !Auth::user()->city )
                return view('pages.user-profile',['err' => 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme']);
            else
            {
                $categories=DB::table('categories')->get();
                return view('rechercher_voiture',['categories' => $categories]);
            }
        }
        else
        return back();
    }

    public function rechercher_voiture(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'category_id' => 'required',
            'year_minimum' => 'required',
            'year_maximum' => 'required',
            'budget' => 'required'

            ]
        );
        if($validator->fails())
        {
            return back();
        }
        // ENREGISTREMENT DES DEMANDES
        $categorie =Category::where('id',$request->category_id)->get();
        if(count($categorie)==0)
        return response()->json(['message' => 'Impossible d\'afficher cette page'], 200);
        else{

            // INSERTION PROPREMENT DIT
            $requestcar=new RequestCar();
            $requestcar->category_id=$request->category_id;
            $requestcar->user_id=auth()->user()->id;
            $requestcar->source="web";
            $requestcar->year_minimum=$request->year_minimum;
            $requestcar->year_maximum=$request->year_maximum;
            $requestcar->budget=$request->budget;

            // ENREGISTREMENT
            if($requestcar->save())
            {
                // RECHERCHE DE L'INFORMATION
                $requestcars=DB::table('request_cars')->leftJoin('categories','categories.id','=','request_cars.category_id')
                ->leftJoin('users','users.id','=','request_cars.user_id')
                ->where('request_cars.id','=',$requestcar->id)
                ->orderby("created_at",'desc')
                ->select('request_cars.*','categories.category_name','users.firstname',
                'users.lastname','users.email','users.phone_number','users.city','users.address')
                ->get();

                $r=$requestcars[0];

                //var_dump($r);die();
                // ENVOI DE MAIL
                $users=array();
                array_push($users,$r->email);
                array_push($users,env('ADMIN_EMAIL'));
                array_push($users,env('LOGISTIQUE_EMAIL'));
                array_push($users,env('COMMERCIAL_EMAIL'));

                try{
                    Mail::to($users)->bcc($users)->queue(new RequestCarMail($r));
                }
                // si le try ne marche pas > exception ici
                catch (Exception $e) {
                    return response()->json($bookings,403);
                }
            }

        }

        // ENVOI DE NOTIFICATION
        $user=User::find($requestcar->user_id);
        $user1=User::find(1);
        $user2=User::find(66);
        $user3=User::find(67);
        // Envoi de notification
        $token1 = $user1->device_token;
        $token2 = $user2->device_token;
        $token3 = $user3->device_token;
        $tokens = [];

        // FONCTION POUR LE TRI AVANT AJOUT
        if($token1)
        $tokens[]=$token1;

        if($token2)
        $tokens[]=$token2;

        if($token3)
        $tokens[]=$token3;

        $from = env('FCM_SERVER_KEY');
        $msg = array
              (
                'body'  => "Merci de traiter cette demande de véhicule!",
                'title' => "Demande de véhicule de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
                'sound' => 'mySound',/*Default sound*/
                'click_action'  => 'https://otrade-company.com/view-requestcars?request_id='.$requestcar->id
              );

        $fields = array
                (
                    'registration_ids' => $tokens,
                    'notification'  => $msg,
                    'data'  => $msg
                );

        $headers = array
                (
                    'Authorization: key=' . $from,
                    'Content-Type: application/json'
                );
        //#Send Reponse To FireBase Server
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, true );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
        $result = curl_exec($ch );
        //dd($result);
        curl_close( $ch );

        $categories=DB::table('categories')->get();
        return view('rechercher_voiture',['categories' => $categories,'success' => 'La recherche a été enregistrée avec succès!']);
    }

    // Formulaire de voiture
    public function formulaire_voiture()
    {
        if(Auth::user()->role=="staff")
        {
            if(!Auth::user()->identifier or !Auth::user()->firstname or !Auth::user()->lastname or !Auth::user()->phone_number or !Auth::user()->city )
                return view('pages.user-profile',['err' => 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme']);
            else
            {
                $categories=DB::table('categories')->get();
                return view('ajouter_voiture',['categories' => $categories]);
            }
        }
        else
        return back();
    }

    // FONCTION D'AJOUT DE VOITURE
    public function ajouter_voiture(Request $request)
    {

        $input=$request->all();
        //var_dump($input);die();

        $validator=Validator::make( $input, [
            'car_name' => 'required|max:100',
            'car_category' => 'required',
            'car_price' => 'required|numeric',
            'car_reg_no' => 'required|max:100',
            'car_year' => 'required|numeric|min:' . (date("Y") - 8) . '|max:' . date("Y"),
            'car_features' => 'required|max:100',
            'car_exterior_img' =>'image|max:5124',
            'car_interior_img' =>'image|max:5124',
            'car_front_img' =>'image|max:5124',
            'car_rear_img' =>'image|max:5124']
        );
        if($validator->fails())
        {
            return back();
        }

        $categorie =Category::where('id',intval($request->car_category))->get();
        $categories=DB::table('categories')->get();

        if(count($categorie)==0)
        return response()->json(['message' => 'Impossible d\'afficher cette page'], 404);
        else{

            // INSERTION PROPREMENT DIT
            $car=new Car();
            $car->car_name=$request->car_name;
            $car->car_category=$request->car_category;


            $car->car_status='Pending';
            $car->car_price_by_staff=$request->car_price;


            $car->car_owner=auth()->user()->id;
            $car->car_reg_no=$request->car_reg_no;
            $car->car_year=$request->car_year;
            $car->car_features=$request->car_features;
            // APPARTENANCE PAR CATEGORIES
            if($request->car_exterior_img!=null){
            $car->car_exterior_img="car_exterior_img";
            }
            if($request->car_interior_img!=null){
            $car->car_interior_img="car_interior_img";
            }
            if($request->car_rear_img!=null){
            $car->car_rear_img="car_rear_img";
            }
            if($request->car_front_img!=null){
            $car->car_front_img="car_front_img";
            }



            // ENREGISTREMENT
            $car->save();
        }

        // ENVOI DE MAIL

        $cs=DB::table('cars')
        ->join('users','users.id','=','cars.car_owner')
        ->select('cars.id','cars.car_name','cars.car_reg_no','cars.car_exterior_img','cars.car_front_img','cars.car_rear_img','users.firstname',
        'users.lastname','users.city','users.type_identifier',
        'users.identifier','users.phone_number','users.email')
        ->where('cars.car_owner', $car->car_owner)
            ->where('cars.id', $car->id)
            ->get();

            $c=$cs[0];

        $user=User::find($car->car_owner);

        // ENVOI EMAIL
        $users=array();
        array_push($users,$user->email);
        array_push($users,env('ADMIN_EMAIL'));
        array_push($users,env('LOGISTIQUE_EMAIL'));


        try{
            Mail::to($users)->bcc($users)->queue(new CarMail($c));
        }
        // si le try ne marche pas > exception ici
        catch (Exception $e) {
            return view('ajouter_voiture',['categories' => $categories, "err" =>  "Le véhicule a été ajouté. Une erreur s'est produite dans l'envoi du mail!"]);
        }

        if($request->hasFile('car_exterior_img'))
            $path1=$request->file('car_exterior_img')->StoreAs('public/Car_'.$car->id,"car_exterior_img.jpg");
        if($request->hasFile('car_interior_img'))
            $path2=$request->file('car_interior_img')->StoreAs('public/Car_'.$car->id,"car_interior_img.jpg");
        if($request->hasFile('car_rear_img'))
            $path3=$request->file('car_rear_img')->StoreAs('public/Car_'.$car->id,"car_rear_img.jpg");
        if($request->hasFile('car_front_img'))
            $path4=$request->file('car_front_img')->StoreAs('public/Car_'.$car->id,"car_front_img.jpg");

        return view('ajouter_voiture',['categories' => $categories, "success" =>  "Le véhicule a été ajouté avec succès!"]);
    }

    // FONCTION SUR L'AFFICHAGE DU PROFIL
    public function profil()
    {
        return view('profil',['utilisateur' => Auth::user()]);
    }

    //HISTORIQUE DES DEMANDES VEHICULES
    public function demande_voitures()
    {
        $requestcars=RequestCar::where('user_id','=',auth()->user()->id)
        ->orderby("updated_at",'desc')
        ->take(12)
        ->get();
        // RETOURS DES REQUESTS
        return view('demande_voitures',['requestcars' => $requestcars]);
    }

    //HISTORIQUE DES DEMANDES DDE CHAUFFEURS
    public function demande_conducteurs()
    {
        $requestdrivers=RequestDriver::where('user_id','=',auth()->user()->id)
        ->orderby("updated_at",'desc')
        ->take(12)
        ->get();
        // RETOURS DES REQUESTS
        return view('demande_conducteurs',['requestdrivers' => $requestdrivers]);
    }

    //HISTORIQUE DES DEMANDES DE GUIDES
    public function demande_guides()
    {
        $requestguides=RequestGuide::where('user_id','=',auth()->user()->id)
        ->orderby("updated_at",'desc')
        ->take(12)
        ->get();
        // RETOURS DES REQUESTS
        return view('demande_guides',['requestguides' => $requestguides]);
    }

    //DEMANDE VEHICULE SPECIFIQUE
    public function demande_voiture(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'request_id' => 'required']
        );
        if($validator->fails())
        {
            $requestcars=RequestCar::where('user_id','=',auth()->user()->id)
            ->orderby("updated_at",'desc')
            ->get();
            // RETOURS DES REQUESTS
            return view('demande_voitures',['requestcars' => $requestcars]);
        }

        // Les jointures
        $rrcars = RRCar::leftJoin('request_cars','r_r_cars.request_id','=','request_cars.id')
        ->leftJoin('cars','r_r_cars.car_id','=','cars.id')
        ->leftJoin('categories','categories.id','=','cars.car_category')
        ->where('request_cars.user_id',auth()->user()->id)
        ->where('request_cars.id',$request->request_id)
        ->select('cars.*','r_r_cars.status','r_r_cars.request_id','categories.category_name','r_r_cars.id as rrcar_id')
        ->get();

        // RETOUR DES INFORMATIONs
        return view('demande_voiture',['rrcars' => $rrcars]);
    }

    //DEMANDE CHAUFFEUR SPECIFIQUE
    public function demande_conducteur(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'request_id' => 'required']
        );
        if($validator->fails())
        {
            return back();
        }

        // Les jointures
        $rrdrivers = RRDriver::leftJoin('request_drivers','r_r_drivers.request_id','=','request_drivers.id')
        ->leftJoin('drivers','r_r_drivers.driver_id','=','drivers.id')
        ->where('request_drivers.user_id',auth()->user()->id)
        ->where('request_drivers.id',$request->request_id)
        ->select('drivers.*','r_r_drivers.status','r_r_drivers.request_id','r_r_drivers.id as rrdriver_id')
        ->get();


        // RETOURS DES REQUESTS
        return view('demande_conducteur',['rrdrivers' => $rrdrivers]);
    }

    //DEMANDE GUIDE SPECIFIQUE
    public function demande_guide(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'request_id' => 'required']
        );
        if($validator->fails())
        {
            return back();
        }

        // Les jointures
        $rrguides = RRGuide::leftJoin('request_guides','r_r_guides.request_id','=','request_guides.id')
        ->leftJoin('guides','r_r_guides.guide_id','=','guides.id')
        ->where('request_guides.user_id',auth()->user()->id)
        ->where('request_guides.id',$request->request_id)
        ->select('guides.*','r_r_guides.status','r_r_guides.request_id','r_r_guides.id as rrguide_id')
        ->get();

        // RETOURS DES REQUESTS
        return view('demande_guide',['rrguides' => $rrguides]);
    }

    // FORMULAIRE RESERVATION VOITURE
    public function formulaire_reservation_voiture(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'rrcar_id' => 'required']
        );
        if($validator->fails())
        {
            return back();
        }
        // ENREGISTREMENT DES DEMANDES
        $rrcars =RRCar::leftJoin('request_cars','r_r_cars.request_id','=','request_cars.id')
        ->where('r_r_cars.id',$request->rrcar_id)
        ->where('request_cars.user_id','=',auth()->user()->id)
        ->get();

        if(count($rrcars)==0)
        return back();
        else{

            // INSERTION PROPREMENT DIT
            $rrcar=RRCar::find($request->rrcar_id);
            $rrcar->status="reserved";
            $rrcar->save();
        }

        // ENVOI DE NOTIFICATION
        $user=User::find($rrcars[0]->user_id);
        $user1=User::find(1);
        $user2=User::find(66);
        $user3=User::find(67);
        // Envoi de notification
        $token1 = $user1->device_token;
        $token2 = $user2->device_token;
        $token3 = $user3->device_token;
        $tokens=[];

        // FONCTION POUR LE TRI AVANT AJOUT
        if($token1)
        $tokens[]=$token1;

        if($token2)
        $tokens[]=$token2;

        if($token3)
        $tokens[]=$token3;

        $from = env('FCM_SERVER_KEY');
        $msg = array
              (
                'body'  => "Merci de prendre en compte cette reservation de véhicule!",
                'title' => "Reservation de véhicule effective de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
                'sound' => 'mySound',/*Default sound*/
                'click_action'  => 'https://otrade-company.com/view-requestcars?request_id='.$rrcar->request_id

              );

        $fields = array
                (
                    'registration_ids'        => $tokens,
                    'notification'  => $msg,
                    'data'  => $msg
                );

        $headers = array
                (
                    'Authorization: key=' . $from,
                    'Content-Type: application/json'
                );
        //#Send Reponse To FireBase Server
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, true );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
        $result = curl_exec($ch );
        //dd($result);
        curl_close( $ch );

        // VEHICULE A AFFICHER
        $car = Car::find($rrcar->car_id);
        $settings=Setting::orderby('id','asc')->get();
        $setting=$settings[0];

        // RETURN
        return view('reserver_voiture',['car' => $car, 'setting' => $setting]);
    }

    // FORMULAIRE RESERVATION CONDUCTEUR
    public function formulaire_reservation_conducteur(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'rrdriver_id' => 'required']
        );
        if($validator->fails())
        {
            return response()->json([
                    "message" => "Erreur de validation!",
                    "errors" => $validator->errors()
                ],422
            );
        }
        // ENREGISTREMENT DES DEMANDES
        $rrdrivers =RRDriver::leftJoin('request_drivers','r_r_drivers.request_id','=','request_drivers.id')
        ->where('r_r_drivers.id',$request->rrdriver_id)
        ->where('request_drivers.user_id','=',auth()->user()->id)
        ->get();

        if(count($rrdrivers)==0)
        return response()->json(['message' => 'Impossible d\'afficher cette page'], 200);
        else{

            // INSERTION PROPREMENT DIT
            $rrdriver=RRDriver::find($request->rrdriver_id);
            $rrdriver->status="reserved";
            $rrdriver->save();
        }

        // ENVOI DE NOTIFICATION
        $user=User::find($rrdrivers[0]->user_id);
        $user1=User::find(1);
        $user2=User::find(66);
        $user3=User::find(67);
        // Envoi de notification
        $token1 = $user1->device_token;
        $token2 = $user2->device_token;
        $token3 = $user3->device_token;
        $tokens=[];



        // FONCTION POUR LE TRI AVANT AJOUT
        if($token1)
        $tokens[]=$token1;

        if($token2)
        $tokens[]=$token2;

        if($token3)
        $tokens[]=$token3;



        $from = env('FCM_SERVER_KEY');
        $msg = array
              (
                'body'  => "Merci de prendre en compte cette reservation de conducteur!",
                'title' => "Reservation de conducteur effective de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",/*Default Icon*/
                'sound' => 'mySound',/*Default sound*/
                'click_action'  => 'https://otrade-company.com/view-requestdrivers?request_id='.$rrdriver->request_id
              );

        $fields = array
                (
                    'registration_ids'        => $tokens,
                    'notification'  => $msg,
                    'data'  => $msg
                );

        $headers = array
                (
                    'Authorization: key=' . $from,
                    'Content-Type: application/json'
                );
        //#Send Reponse To FireBase Server
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, true );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
        $result = curl_exec($ch );
        //dd($result);
        curl_close( $ch );

         // VEHICULE A AFFICHER
         $driver = Car::find($rrdriver->driver_id);
         $settings=Setting::orderby('id','asc')->get();
         $setting=$settings[0];

         // RETURN
         return view('index',['success' => "La réservation de conducteur a été effectuée avec succès!"]);
    }

    // FORMULAIRE RESERVATION GUIDE
    public function formulaire_reservation_guide(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'rrguide_id' => 'required']
        );
        if($validator->fails())
        {
            return back();
        }
        // ENREGISTREMENT DES DEMANDES
        $rrguides =RRGuide::leftJoin('request_guides','r_r_guides.request_id','=','request_guides.id')
        ->where('r_r_guides.id',$request->rrguide_id)
        ->where('request_guides.user_id','=',auth()->user()->id)
        ->get();

        if(count($rrguides)==0)
        return back();
        else{

            // INSERTION PROPREMENT DIT
            $rrguide=RRGuide::find($request->rrguide_id);
            $rrguide->status="reserved";
            $rrguide->save();
        }

        // ENVOI DE NOTIFICATION
        $user=User::find($rrguides[0]->user_id);
        $user1=User::find(1);
        $user2=User::find(66);
        $user3=User::find(67);
        $token1 = $user1->device_token;
        $token2 = $user2->device_token;
        $token3 = $user3->device_token;
        $tokens=[];

        if($token1)
        $tokens[]=$token1;

        if($token2)
        $tokens[]=$token2;

        if($token3)
        $tokens[]=$token3;

        $from = env('FCM_SERVER_KEY');
        $msg = array
              (
                'body'  => "Merci de prendre en compte cette reservation de guide!",
                'title' => "Reservation de guide effective de ".$user->firstname.' '.$user->lastname,
                'receiver' => 'erw',
                'icon'  => "https://otrade-company.com/img/eyalocar.jpeg",
                'sound' => 'mySound',
                'click_action'  => 'https://otrade-company.com/view-requestguides?request_id='.$rrguide->request_id
              );

        $fields = array
                (
                    'registration_ids'        => $tokens,
                    'notification'  => $msg,
                    'data'  => $msg
                );

        $headers = array
                (
                    'Authorization: key=' . $from,
                    'Content-Type: application/json'
                );
        $ch = curl_init();
        curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
        curl_setopt( $ch,CURLOPT_POST, true );
        curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
        curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, true );
        curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
        $result = curl_exec($ch );
        curl_close( $ch );

        // RETURN
        return view('index',['success' => "La réservation de guide a été effectuée avec succès!"]);
    }

    // RESERVER VOITURE
    // AJOUT DE RESERVATION
    public function reserver_voiture(Request $request)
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
                    $retour="index";
                    $messager="La réservation a été ajoutée, Le paiement (BONUS) a été effectué avec succès!";

                }
                else
                {
                    $retour="pages.kkiapay";
                    $messager="Merci  de passer au  paiement proprement dit!";
                    $payment->payment_method="KKIAPAY";
                }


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
                return view($retour, ['payment' => $payment,'data' => $data,'success' => $messager]);
            }
            // VERIFICATION AVANT REETOUR DES PAGES SOIT DE PAIEMENT OU D4'ATTAENTE DE VALIDATION

            return view($retour, ['payment' => $payment,'data' => $data,'success' => $messager]);
        }
        else
            return back();
    }

    // MES RESERVATIONS
    public function reservations(Request $request)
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
        'cars.car_features','cars.id as car_id','cars.car_exterior_img',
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
        'cars.car_features','cars.id','cars.car_exterior_img',
        'cars.car_status') // Group by booking ID to avoid duplicate rows
        ->orderBy('bookings.id', 'desc')
        ->get();

        // RETOUR
        return view('reservations',['bookings' => $bookings]);
    }

    // MES PAIEMENTS
    public function paiements(Request $request)
    {
        $payments=DB::table('payments')
        ->join('bookings','bookings.id','=','payments.payment_booking')
        ->join('users','users.id','=','bookings.booking_user')
        ->where('users.id',Auth::user()->id)
        ->select('payments.*','users.lastname','users.firstname')
        ->orderBy('payments.id', 'desc')
        ->get();
        return view('paiements',['payments' => $payments]);
    }

    // PAYER LE RESTE DES SOUS
    public function payer(Request $request)
    {
        // RECHERCHE DE LA RESERVATION
        $booking=Booking::find($request->booking_id);

        // RECUPERATION DES PARAMETRES
        $settings=Setting::orderby('id','asc')->get();
        $setting=$settings[0];

        $remaining=$booking->booking_amount;
        $payments = Payment::where([['payment_booking',$booking->id],['payment_status','Verified']])
        ->sum('payment_amount');
        $remaining-=$payments;

        if($remaining<=0)
        return back();

        // RECUPERATION DE LA LIGNE DE L'UTILISATEUR
        $user = User::find($booking->booking_user);
        // VERIFICARTION DE L'UTILISATEUR QUI  PAIE
        if(Auth::user()->id==$booking->booking_user)
        {


            $payment=new Payment();
            // RECUPERATION DES PARAMETRES
            $settings=Setting::orderby('id','asc')->get();
            $setting=$settings[0];

            // CONTROLE DE LA METHODE DE PAIEMENT
            if(($setting->allow_bonus==1) &&  ($user->bonus >= ($remaining)))
            {
                // Diminution de user bonus
                $user->bonus = $user->bonus-$remaining;
                $user->save();
                $payment->payment_method="BONUS";
                $retour="index";
                $messager="Le paiement (BONUS) a été effectué avec succès!";

            }
            else
            {
                $retour="pages.kkiapay";
                $messager="Merci  de passer au  paiement proprement dit!";
                $payment->payment_method="KKIAPAY";
            }

            $payment->payment_amount=$remaining;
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
            // CONTROLE DE LA METHODE DE PAIEMENT
            try{
                Mail::to($users)->bcc($users)->queue(new PaymentMail($payment));
            }
            catch (Exception $e) {
                return view($retour, ['payment' => $payment,'data' => $data,'success' => $messager]);
            }
            // VERIFICATION AVANT REETOUR DES PAGES SOIT DE PAIEMENT OU D4'ATTAENTE DE VALIDATION

            return view($retour, ['payment' => $payment,'data' => $data,'success' => $messager]);
        }
        return back();
    }
}
