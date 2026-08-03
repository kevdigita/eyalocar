<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Car;
use App\Models\Category;

class CategoryController extends Controller
{
    public function list(Request $request)
    {
        $category=Category::find($request->category_id);
        if($category)
        {       
        
            
                $cars=DB::table('cars')
                ->leftJoin('categories','categories.id','=','cars.car_category')
                ->select('cars.id','cars.car_name','cars.car_year','cars.car_owner','cars.car_status','cars.car_price','categories.category_name','cars.car_reg_no')
                ->where([['cars.car_status','Available'],['categories.id',$category->id]])
                ->orderBy('cars.id', 'desc')
                ->get();


           


            $categories=DB::table('categories')
                    ->get();
            return response()->json(['cars' => $cars]);
        }
        
        // Vehicules toutes categories confondues    
        $cars=DB::table('cars')
        ->leftJoin('categories','categories.id','=','cars.car_category')
        ->select('cars.id','cars.car_name','cars.car_owner','cars.car_status','cars.car_price','categories.category_name','cars.car_reg_no')
        ->where('cars.car_status','Available')
        ->orderBy('cars.id', 'desc')
        ->get();
        
        //
        $categories=DB::table('categories')
        ->get();

        return response()->json(["data"=>['cars' => $cars,'categories' => $categories]],200);
    }  
}
