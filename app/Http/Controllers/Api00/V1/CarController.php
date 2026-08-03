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
use App\Models\Category;

use App\Mail\CarMail;
use App\Mail\ApproveCar;
use App\Mail\DisapproveCar;


class CarController extends Controller
{
    public function list()
    {
        
        $cars=DB::table('cars')
        ->leftJoin('categories','categories.id','=','cars.car_category')
        ->select('cars.id','cars.car_name','cars.car_year','cars.car_owner','cars.car_status','cars.car_price','categories.category_name','cars.car_reg_no')
        ->where('cars.car_status','Available')
        ->orWhere('cars.car_owner',auth()->user()->id)
        ->orderBy('cars.id', 'desc')
        ->get();
        

        $categories=DB::table('categories')
                ->get();

        return response()->json(['cars' => $cars]);
    }

    // FORMAULAIRE D4AJOUT DE VEHICULE
    public function form()
    {
        $categories=DB::table('categories')
        ->get();
        return response()->json(['categories'=> $categories]);
    }


    public function add(Request $request)
    {
                  // ENREGISTREMENT DE L'IMAGE
        $categorie =Category::where('id',$request->car_category)->get();
      
        if(count($categorie)==0)
        return response()->json(["data"=>['message' => 'Impossible d\'afficher cette page']], 200);
        else{

            // INSERTION PROPREMENT DIT
            $car=new Car();
            $car->car_name=$request->car_name;
            $car->car_category=$request->car_category;
            $car->car_status='Available';
            $car->car_price_by_staff=$request->car_price;
            $car->car_price=0;

            $car->car_owner=$request->id;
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
            

            if($request->car_exterior_img!=null){
            $path1=imagepng(imagecreatefromstring(base64_decode($request->car_exterior_img)),'public/Car_'.$car->id,"car_exterior_img.jpg");
            }

            if($request->car_interior_img!=null){
            $path1=imagepng(imagecreatefromstring(base64_decode($request->car_interior_img)), 'public/Car_'.$car->id,"car_interior_img.jpg");
            }
            
            if($request->car_rear_img!=null){
            $path1=imagepng(imagecreatefromstring(base64_decode($request->car_rear_img)), 'public/Car_'.$car->id,"car_rear_img.jpg");
            }
            
            if($request->car_front_img!=null){
            $path1=imagepng(imagecreatefromstring(base64_decode($request->car_front_img)), 'public/Car_'.$car->id,"car_front_img.jpg");
            }


            $cs=DB::table('cars')
            ->join('users','users.id','=','cars.car_owner')
            ->select('cars.id','cars.car_name','cars.car_reg_no','cars.car_exterior_img','cars.car_front_img','cars.car_rear_img','users.firstname',
            'users.lastname','users.city','users.type_identifier',
            'users.identifier','users.phone_number','users.email')                
            ->where('cars.car_owner', $request->user()->id)
            ->where('cars.id', $car->id)
            ->get();

            $c=$cs[0];

                // EN VOID  E MAIL
            $users=array();
            array_push($users,$request->user()->email);
            array_push($users,env('ADMIN_EMAIL'));
        }
        
        
        
            $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.id','cars.car_name','cars.car_year','cars.car_owner','cars.car_status','cars.car_price','categories.category_name','cars.car_reg_no')
            ->where('cars.car_status','Available')
            ->orWhere('cars.car_owner',$request->user()->id)
            ->orderBy('cars.id', 'desc')
            ->get();
        

        $categories=DB::table('categories')
            ->get();
        
        try{
            Mail::to($users)->bcc($users)->queue(new CarMail($c));
        }
        // si le try ne marche pas > exception ici
        catch (Exception $e) {
            return response()->json(["data"=>['cars' => $cars,'categories' => $categories, 'message' => 'Le véhicule a été ajoutée avec succès! Mais une erreur est survenue lors de l\'envoi du mail!']]);
        }    
        return response()->json(["data"=>['cars' => $cars,'categories' => $categories]]);

        
    }

    public function see(Request $request)
    {
        $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.*','categories.category_name')
            ->where('cars.id', $request->car_id)
            ->get();

            
        $c=array();

        if(count($cars)>0)
        {
            $c=$cars[0];
            // VERIFICATION DU STATUT DU VEHICULE AVANT AFFICHAGE
            if($c->car_status=="Hired" or $c->car_status=="Available")
            return response()->json(["data"=>['car' => $c,'message' => '']],200);
            else
            return response()->json(["data"=>['message' => 'Impossible d\'afficher ce véhicule!']],200);
        }
        else
        return response()->json(["data"=>['message' => 'Impossible d\'afficher ce véhicule!']],200);
    }

    public function edit(Request $request)
    {
        $categories=DB::table('categories')
        ->get();

        $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.*','categories.category_name')
            ->where('cars.id', $request->car_id)
            ->get();

            
        $c=array();

        if(count($cars)>0)
        {
            $c=$cars[0];
            // VERIFICATION DU STATUT DU VEHICULE AVANT AFFICHAGE
            if(($c->car_owner==auth()->user()->id and $c->car_status=="Pending") or auth()->user()->role=="admin")
            return response()->json(['c' => $c,'categories' => $categories]);
            else
            return response()->json([],200);
        }
        else
            return response()->json([],200);

        return response()->json(["data"=>['c' => $c,'categories' => $categories]]);
    }

    public function update(Request $request)
    {
        // ENREGISTREMENT DE L'IMAGE
        $categorie =Category::where('id',$request->car_category)->get();
        $validator = Validator::make($request->all(),[

            'car_exterior_img' =>'image|max:5124',
            'car_interior_img' =>'image|max:5124',
            'car_front_img' =>'image|max:5124',
            'car_rear_img' =>'image|max:5124',
            
            ]);

            $car=Car::find($request->id);
            $c=$car;

            if($validator->fails() or count($categorie)==0 or (($c->car_owner!=auth()->user()->id or $c->car_status!="Pending") and auth()->user()->role!="admin"))
            return response()->json([],200);
            else{

                // INSERTION PROPREMENT DIT
                $car=Car::find($request->id);
                $car->car_name=$request->car_name;
                $car->car_price=$request->car_price;
                $car->car_category=$request->car_category;

                 // AJOUT PAR UN ADMIN
                 if(auth()->user()->role=="admin")
                 {
                     $car->car_status='Available';
                     $car->car_price=$request->car_price;
                 }
                 
                 // AJOIUT PAR UN STAFF
                 if(auth()->user()->role=="staff")
                 {
                     $car->car_status='Pending';
                     $car->car_price_by_staff=$request->car_price;
                 }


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
               
                $car->save();

                if($request->car_exterior_img!=null){
                $path1=$request->file('car_exterior_img')->StoreAs('public/Car_'.$car->id,"car_exterior_img.jpg");
                }

                if($request->car_interior_img!=null){
                $path2=$request->file('car_interior_img')->StoreAs('public/Car_'.$car->id,"car_interior_img.jpg");
                }

                if($request->car_rear_img!=null){
                $path3=$request->file('car_rear_img')->StoreAs('public/Car_'.$car->id,"car_rear_img.jpg");
                }

                if($request->car_front_img!=null){
                $path4=$request->file('car_front_img')->StoreAs('public/Car_'.$car->id,"car_front_img.jpg");
                }

                
            }
            
                $cars=DB::table('cars')
                ->leftJoin('categories','categories.id','=','cars.car_category')
                ->select('cars.id','cars.car_name','cars.car_year','cars.car_owner','cars.car_status','cars.car_price','categories.category_name','cars.car_reg_no')
                ->where('cars.car_status','Available')
                ->orWhere('cars.car_owner',$request->user()->id)
                ->orderBy('cars.id', 'desc')
                ->get();
           

        $categories=DB::table('categories')
            ->get();

        return response()->json(["data"=>['cars' => $cars,'categories' => $categories]]);
    }

    public function rent(Request $request)
    {
        $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.*','categories.category_name')
            ->where('cars.id', $request->car_id)
            ->where('cars.car_status', 'Available')
            ->get();

            
        $c=array();

        if(count($cars)>0)
        {
            $c=$cars[0];
            // VERIFICATION DU STATUT DU VEHICULE AVANT AFFICHAGE
            return response()->json(["data"=>['car' => $c,]]);
            
        }
        else
            return response()->json(["data"=>['message' => 'Impossible de réserver ce véhicule']]);
    }


}
