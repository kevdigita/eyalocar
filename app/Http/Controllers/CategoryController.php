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
use App\Models\Category;

class CategoryController extends Controller
{
    public function list(Request $request)
    {
        // AFFICHAGE FILTRE
        $category=Category::find($request->category_id);
        if($category)
        {       
            if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
            {
                $cars=DB::table('cars')
                ->join('categories','categories.id','=','cars.car_category')
                ->join('users','users.id','=','cars.car_owner')
                ->where([['cars.car_status','Available'],['categories.id',$category->id]])
                ->orWhere([['cars.car_status','Hired'],['categories.id',$category->id]])
                ->select('cars.*','categories.category_name','users.lastname','users.firstname','users.phone_number','users.email','users.type_identifier','users.identifier')
                ->orderBy('cars.car_status', 'asc')
                ->get();
            }
            elseif(Auth::user()->role=="staff")
            {
                $cars=DB::table('cars')
                ->leftJoin('categories','categories.id','=','cars.car_category')
                ->select('cars.id','cars.car_name','cars.car_owner','cars.car_status','cars.car_price','categories.category_name','cars.car_reg_no')
                ->where([['cars.car_status','Available'],['categories.id',$category->id]])
                ->orderBy('cars.id', 'desc')
                ->get();
            }
            

            $categories=DB::table('categories')
                    ->get();

            return view('pages.list-cars-by-category',['cars' => $cars,'categories' => $categories,'category' => $category]);
        }
        
        // AFFICHAGE TOUTE CATEGORIESS CONFONDUES
        if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
        {
           
            $cars=DB::table('cars')
            ->join('categories','categories.id','=','cars.car_category')
            ->join('users','users.id','=','cars.car_owner')
            ->where('cars.car_status','Available')
            ->orWhere('cars.car_status','Hired')
            ->select('cars.*','categories.category_name','users.lastname','users.firstname','users.phone_number','users.email','users.type_identifier','users.identifier')
            ->orderBy('cars.car_status', 'asc')
            ->get();
        }
        elseif(Auth::user()->role=="staff")
        {
            $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.id','cars.car_name','cars.car_owner','cars.car_status','cars.car_price','categories.category_name','cars.car_reg_no')
            ->where('cars.car_status','Available')
            ->orderBy('cars.id', 'desc')
            ->get();
        }
        

        $categories=DB::table('categories')
                ->get();

        return view('pages.list-cars-by-category',['cars' => $cars,'categories' => $categories]);
    }

    public function update(Request $request)
    {
        //var_dump($request->car_id);die();
        $car=Car::find($request->car_id);
        if($car and $request->action=="00"){
            $car->car_status='Available';
            $car->save();
        }
        else{
            $car->car_status='Hired';
            $car->save();
        }    
    }  
}
