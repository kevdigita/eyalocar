<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Category;

//use App\Mail\TarifMail;

class TarifController extends Controller
{
    public function list()
    {
        if(Auth::user()->role=="admin" or auth()->user()->role=="commercial" or auth()->user()->role=="logistique")
        {
            $tarifs=DB::table('categories')
            ->where('category_status','!=',"Deleted")
            ->orderBy('id', 'desc')
            ->get();
            return view('pages.list-tarifs',['tarifs' => $tarifs]);
        }
        else{
            return back();
        }
        
        
    }

    public function form()
    {
        if(Auth::user()->role=="admin" or auth()->user()->role=="commercial" or auth()->user()->role=="logistique")
        {
            if(!Auth::user()->identifier or !Auth::user()->firstname or !Auth::user()->lastname or !Auth::user()->phone_number or !Auth::user()->city )
                return view('pages.user-profile',['err' => 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme']);
            else
                return view('pages.form-tarifs');
        }
        else
        return back();
    }

    public function add(Request $request)
    {
        // ENREGISTREMENT DE L'IMAGE
        $validator = Validator::make($request->all(),[

            'category_photo' =>'image|max:5124',
            
            ]);
            if($validator->fails() or (Auth::user()->role!="admin" and auth()->user()->role!="commercial" and auth()->user()->role!="logistique"))
            return back();
            else{
                // INSERTION PROPREMENT DIT
                $tarif=new Category();
                $tarif->category_name=$request->category_name;
                $tarif->category_description=$request->category_description;
                $tarif->category_reduction=$request->category_reduction;
                $tarif->category_tarif_apd=$request->category_tarif_apd;

                // APPARTENANCE PAR CATEGORIES
                if($request->category_photo!=null){
                $tarif->category_photo="photo";
                }
               // ENREGISTREMENT
                $tarif->save();
                // SAUVEGARDE DE L'IMLAGE
                if($request->category_photo!=null){
                $path=$request->file('category_photo')->StoreAs('public/Categorie_'.$tarif->id,"photo.png");
                }
            }
            
            
            $tarifs=DB::table('categories')
            ->where('category_status','!=',"Deleted")
            ->orderBy('id', 'desc')
            ->get();

            return view('pages.list-tarifs',['tarifs' => $tarifs,'success' => 'La catégorie et son tarif ont été créés avec succès!']);
    }

    public function edit(Request $request)
    {
        $tarifs=DB::table('categories')
            ->where('id', $request->tarif_id)
            ->get();  
        $tarif=array();

        if(count($tarifs)>0)
        {
            $tarif=$tarifs[0];
            // VERIFICATION DU STATUT DU VEHICULE AVANT AFFICHAGE
            if(auth()->user()->role=="admin" or auth()->user()->role=="commercial" or auth()->user()->role=="logistique")
            return view('pages.edit-tarifs',['tarif' => $tarif]);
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
            'category_photo' =>'image|max:5124']);

            $tarif=Category::find($request->id);

            if($validator->fails() or (auth()->user()->role!="admin" and auth()->user()->role!="commercial" and auth()->user()->role!="logistique"))
            return back();
            else{

                // INSERTION PROPREMENT DIT
                $tarif=Category::find($request->id);
                $tarif->category_name=$request->category_name;
                $tarif->category_description=$request->category_description;
                $tarif->category_tarif_apd=$request->category_tarif_apd;
                $tarif->category_reduction=$request->category_reduction;
                if($request->category_photo!=null){
                $tarif->category_photo="photo";
                }

                //  ENREGISTREMENT PROPREMENT DIT
                $tarif->save();
                // STOCKAGE DE L'IMAGE
                if($request->category_photo!=null){
                $path1=$request->file('category_photo')->StoreAs('public/Categorie_'.$tarif->id,"photo.png");
                }  
            }  
            $tarifs=DB::table('categories')
            ->where('category_status','!=',"Deleted")
            ->orderBy('id', 'desc')
            ->get();

            return view('pages.list-tarifs',['tarifs' => $tarifs,'success' => 'La catégorie et son tarif ont été mis à jour avec succès!']);
    }

    public function delete(Request $request)
    {
        $tarif=Category::find($request->id);
        if((Auth::user()->role=="admin" or auth()->user()->role=="commercial" or auth()->user()->role=="logistique") and $tarif)
        {
            $cars=DB::table('cars')->leftJoin('categories','categories.id','cars.car_category')
            ->where('categories.id', $tarif->id)->count();

            if($cars!=0)
            {
                $tarifs=DB::table('categories')
                ->where('category_status','!=',"Deleted")
                ->orderBy('id', 'desc')
                ->get();   

                return view('pages.list-tarifs',['tarifs' => $tarifs,'err' => 'Impossible de supprimer cette catégorie car elle contient encore des véhicules!']);
            }

            $tarif->category_status="Deleted";
            $tarif->save();

            $tarifs=DB::table('categories')
            ->where('category_status','!=',"Deleted")
            ->orderBy('id', 'desc')
            ->get();

            return view('pages.list-tarifs',['tarifs' => $tarifs,'success' => 'La catégorie a été supprimé avec succès!']);
        }
        else
            return redirect('/list-tarifs');
    }
}
