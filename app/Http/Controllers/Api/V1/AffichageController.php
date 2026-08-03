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
use App\Models\Feedback;
use App\Models\Category;
use App\Mail\ContactMail;


class AffichageController extends Controller
{
    public function index(Request $request)
    {
        $fb=DB::table('feedback')
        ->leftJoin('users','users.id','=','feedback.feedback_user')
        ->select('users.lastname','users.firstname','feedback.feedback_content')
        ->where('feedback.feedback_status','Published')
        ->orderBy('feedback.id', 'desc')
        ->limit(3)
        ->get();
        
       // return response()->json('index');
        return response()->json(['fb' => $fb],200);
    }

    public function about(Request $request)
    {
        return response()->json(['message' => 'La page de présentation de O\'TRADE COMPANY!']);
    }
    
    public function policy(Request $request)
    {
        return response()->json(['message' => 'La politique de confidentialité de O\'TRADE COMPANY!']);
    }

    public function contact(Request $request)
    {
        $state=0;
        if($request->nom and $request->message and $request->telephone and $request->email)
        {
            $state=1;
            $users=array();
            array_push($users,env('ADMIN_EMAIL'));
            //Mail::to($users)->bcc($users)->queue(new ContactMail($request->all()));
            
            return response()->json(['state' => $state, 'message' => 'Votre message a été envoyté avec succès'],200);
        }
        else
        return response()->json(['state' => $state],200);
    }

    public function lista(Request $request)
    {
        $category=Category::find($request->category_id);
        if($category)
        {       
        
            
                $cars=DB::table('cars')
                ->leftJoin('categories','categories.id','=','cars.car_category')
                ->select('cars.id','cars.car_name','cars.car_features','cars.car_status','cars.car_price',
            'categories.category_name','cars.car_exterior_img','cars.car_interior_img','cars.car_rear_img',
            'cars.car_front_img','cars.car_reg_no')
                ->where([['cars.car_status','Available'],['categories.id',$category->id]])
                ->orderBy('cars.id', 'desc')
                ->get();

            return response()->json(['cars' => $cars]);
        }
        
       
    }  

    public function cars(Request $request)
    {
        $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.id','cars.car_name','cars.car_features','cars.car_status','cars.car_price',
            'categories.category_name','cars.car_exterior_img','cars.car_interior_img','cars.car_rear_img',
            'cars.car_front_img','cars.car_reg_no')
            ->where('cars.car_status','Available')
            ->orWhere('cars.car_status','Hired')
            ->orderBy('cars.id', 'desc')
            ->get();

        /*$categories=DB::table('categories')
            ->get();*/

        return response()->json(["cars" => $cars]);
    }

    public function view_car(Request $request)
    {

//$o=$_POST['goes'];
//return $o;
        $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.*','categories.category_name')
            ->where('cars.id',  $_POST['goes'])
            ->get();

           
        $car=array();

        if(count($cars)>0)
        {
            $car=$cars[0];
            // VERIFICATION DU STATUT DU VEHICULE AVANT AFFICHAGE
            if($car->car_status=="Hired" or $car->car_status=="Available")
            return response()->json( ['car' => $car]
            );
            else
            return response()->json(['message'  => 'L\'état du  véhicule a changé!'],200);
        }
        else
            return response()->json(['message'  => 'desole!'+$request->car_id],200);
        
   
   
       
     }     

    public function view_category(Request $request)
    {
        $category=Category::find($request->category_id);

        if($category)
        {
            $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.id','cars.car_name','cars.car_status','cars.car_price','categories.category_name','cars.car_exterior_img','cars.car_reg_no')
            ->where([['cars.car_status','Available'],['categories.id',$request->category_id]])
            ->orWhere([['cars.car_status','Hired'],['categories.id',$request->category_id]])
            ->orderBy('cars.id', 'desc')
            ->get();

                
            $categories=DB::table('categories')
                ->get();

            return response()->json(['category' => $category,'cars' => $cars,'categories' => $categories],200);
        }
        else
        {
            $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.id','cars.car_name','cars.car_status','cars.car_price','categories.category_name','cars.car_exterior_img','cars.car_reg_no')
            ->where('cars.car_status','Available')
            ->orWhere('cars.car_status','Hired')
            ->orderBy('cars.id', 'desc')
            ->get();

            $categories=DB::table('categories')
                ->get();

            return response()->json(['cars' => $cars,'categories' => $categories]);
        }
    }

    public function alerte(Request $request)
    {
        return response()->json('alerte');
    }
    
    public function list_conducteur(Request $request)
    {
        $conducteurs=DB::table('drivers')->select('id','driver_firstname','driver_lastname','driver_photo')
        ->where('driver_type','Véhicule léger')->where('driver_status','Published')->get();

    

       // return response()->json(['vlourd' => $vlourd,'vleger' => $vleger]);


        return response()->json(['conducteurs' => $conducteurs]);
    }


     public function list_conducteurs(Request $request)
    {
        $vlourd=DB::table('drivers')->select('id','driver_firstname','driver_lastname','driver_photo')
        ->where('driver_type','Véhicule lourd')->where('driver_status','Published')->get();

        $vleger=DB::table('drivers')->select('id','driver_firstname','driver_lastname','driver_photo')
        ->where('driver_type','Véhicule léger')->where('driver_status','Published')->get();

        return response()->json(['vlourd' => $vlourd,'vleger' => $vleger]);


        return response()->json(['conduct' => $cars]);
    }

    public function tarif(Request $request)
    {
        $categories=DB::table('categories')->get();
        return response()->json(['categories' => $categories]);
    }

}