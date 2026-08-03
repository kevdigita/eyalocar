<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Category;


class AffichageController extends Controller
{
    public function cars(Request $request)
    {
        $input=$request->all();
        $validator=Validator::make( $input, [
            'category_id' => 'required',
            'year_minimum' => 'required',
            'year_maximum' => 'required',
            'budget' => 'required']
        );
        if($validator->fails())
        {
            return response()->json([
                    "message" => "Erreur de validation!",
                    "errors" => $validator->errors()
                ],422
            );
        }

        $cars = DB::table('cars')
        ->leftJoin('categories', 'categories.id', '=', 'cars.car_category')
        ->select('cars.id', 'cars.car_name', 'cars.car_features', 'cars.car_status', 'cars.car_price', 
        'categories.category_name', 'cars.car_exterior_img', 'cars.car_interior_img',
         'cars.car_front_img', 'cars.car_rear_img','cars.car_reg_no')
        ->where([
            ['cars.car_status', '=', 'Available'],
            ['categories.id', '=', $request->category_id],
            ['cars.car_year', '<=', $request->year_maximum],
            ['cars.car_year', '>=', $request->year_minimum] // Use >= instead of <= for the minimum year
        ])
        ->orWhere([
            ['cars.car_status', '=', 'Hired'],
            ['categories.id', '=', $request->category_id],
            ['cars.car_year', '<=', $request->year_maximum],
            ['cars.car_year', '>=', $request->year_minimum] // Use >= instead of <= for the minimum year
        ])
        ->orderBy('cars.id', 'desc')
        ->get();


        return response()->json($cars,200);
    }

    public function view_car(Request $request)
    {
        $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.*','categories.category_name')
            ->where('cars.id',  $request->car_id)
            ->get();

        $car=array();

        if(count($cars)>0)
        {
            $car=$cars[0];
            // VERIFICATION DU STATUT DU VEHICULE AVANT AFFICHAGE
            if($car->car_status=="Hired" or $car->car_status=="Available")
            return response()->json( $car,200);
            else
            return response()->json(['message'  => 'L\'état du  véhicule a changé!'],200);
        }
        else
            return response()->json(['message'  => 'Impossible de trouver ce véhicule!'],200); 
    }     
    public function view_category(Request $request)
    {
        $category=Category::find($request->category_id);
        if($category)
        {
            return response()->json($category,200);
        }
        else
        {
            $categories=DB::table('categories')->where('category_status','!=','Deleted')->get();
            return response()->json($categories,200);
        }
    }
    
    public function list_conducteur(Request $request)
    {
        $conducteurs=DB::table('drivers')
        ->select('id','driver_city','driver_year','driver_type','driver_photo')
        ->where('driver_status','Published')->get();
        return response()->json($conducteurs,200);
    }


     public function list_conducteurs(Request $request)
    {
        $vlourd=DB::table('drivers')->select('id','driver_firstname','driver_lastname','driver_city','driver_type','driver_photo')
        ->where('driver_type','Véhicule lourd')->where('driver_status','Published')->get();

        $vleger=DB::table('drivers')->select('id','driver_firstname','driver_lastname','driver_city','driver_type','driver_photo')
        ->where('driver_type','Véhicule léger')->where('driver_status','Published')->get();

        return response()->json([$vlourd,$vleger],200);
    }

    public function tarif(Request $request)
    {
        $categories=DB::table('categories')->where('category_status','!=','Deleted')->get();
        return response()->json($categories,200);
    }

}