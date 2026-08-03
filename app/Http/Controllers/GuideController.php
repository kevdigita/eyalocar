<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Guide;

use App\Mail\GuideMail;
use App\Mail\PublishGuide;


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

class GuideController extends Controller
{
    public function list()
    {
        if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
        {
            $guides=DB::table('guides')
            ->where('guides.guide_status','!=','Deleted')
            ->orderBy('guides.id', 'desc')
            ->get();
            return view('pages.list-guides',['guides' => $guides]);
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
                return view('pages.form-guides');
        }
        else
        return back();
    }

    // Champs texte multi-valeurs (villes, sites touristiques) envoyés en liste séparée par des virgules
    private function toArray($value)
    {
        if(is_array($value))
            return array_values(array_filter(array_map('trim', $value)));

        if($value===null or $value==="")
            return [];

        return array_values(array_filter(array_map('trim', explode(',', $value))));
    }

    // Champs numériques nullable : évite d'insérer une chaîne vide dans une colonne int/decimal (erreur SQL en mode strict)
    private function toNullableNumber($value)
    {
        return ($value === null or $value === '') ? null : $value;
    }

    public function add(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'guide_photo' =>'image|max:5124',
            'guide_certification_file' =>'nullable|image|max:5124',
        ]);

        if($validator->fails() or (Auth::user()->role!="admin" and Auth::user()->role!="logistique"))
        return back();
        else{

            $guide=new Guide();
            $guide->guide_lastname=$request->guide_lastname;
            $guide->guide_firstname=$request->guide_firstname;
            $guide->guide_gender=$request->guide_gender;
            $guide->guide_age=$this->toNullableNumber($request->guide_age);
            $guide->guide_nationality=$request->guide_nationality;
            $guide->guide_country=$request->guide_country;
            $guide->guide_email=$request->guide_email;
            $guide->guide_whatsapp=$request->guide_whatsapp;
            $guide->guide_languages=$this->toArray($request->guide_languages);
            $guide->guide_bio=$request->guide_bio;
            $guide->guide_experience_years=$this->toNullableNumber($request->guide_experience_years);
            $guide->guide_specialties=$this->toArray($request->guide_specialties);
            $guide->guide_has_certification=$request->has('guide_has_certification');
            $guide->guide_cities=$this->toArray($request->guide_cities);
            $guide->guide_tourist_sites=$this->toArray($request->guide_tourist_sites);
            $guide->guide_services=$this->toArray($request->guide_services);
            $guide->guide_rate=$this->toNullableNumber($request->guide_rate);
            $guide->guide_availability=$request->guide_availability;

            $guide->guide_user=Auth::user()->id;

            if($request->guide_certification_file!=null){
                $guide->guide_certification_file=getRandomString(30)."cert";
            }

            if($request->guide_photo!=null){
                $guide->guide_photo="photo";
            }

            $guide->save();

            if($request->guide_certification_file!=null){
                $request->file('guide_certification_file')->StoreAs('public/Guides',$guide->guide_certification_file.".jpg");
            }

            if($request->guide_photo!=null){
                $request->file('guide_photo')->StoreAs('public/Guide_'.$guide->id,"photo.jpg");
            }

            $guides=DB::table('guides')
            ->where('guide_user', Auth::user()->id)
            ->where('id', $guide->id)
            ->get();

            $c=$guides[0];

            $users=array();
            array_push($users,Auth::user()->email);
            array_push($users,$c->guide_email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('LOGISTIQUE_EMAIL'));
        }

        if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
        {
            $guides=DB::table('guides')
            ->where('guides.guide_status','!=','Deleted')
            ->orderBy('guides.id', 'desc')
            ->get();
        }
        else{
            $guides=DB::table('guides')
            ->where('guide_status','!=','Deleted')
            ->where('guide_user',Auth::user()->id)
            ->orderBy('id', 'desc')
            ->get();
        }

        try{
            Mail::to($users)->bcc($users)->queue(new GuideMail($c));
        }
        catch (\Exception $e) {
            return view('pages.list-guides',['guides' => $guides, 'err' => 'Le guide a été ajouté avec succès!\n Mais impossible d\'envoyer le mail!']);
        }
        return view('pages.list-guides',['guides' => $guides,'success' => 'Le guide a été ajouté avec succès!']);
    }

    public function edit(Request $request)
    {
        $guides=DB::table('guides')
            ->where('guides.id', $request->guide_id)
            ->get();

        $c=array();

        if(count($guides)>0)
        {
            $c=$guides[0];
            if(($c->guide_user==auth()->user()->id) or auth()->user()->role=="admin" or Auth::user()->role=="logistique")
                return view('pages.edit-guides',['c' => $c]);
            else
            return back();
        }
        else
            return back();
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'guide_photo' =>'nullable|image|max:5124',
            'guide_certification_file' =>'nullable|image|max:5124',
        ]);

        $guide=Guide::find($request->id);
        $c=$guide;

        if($validator->fails() or (($c->guide_user!=auth()->user()->id) and auth()->user()->role!="admin" and Auth::user()->role!="logistique"))
        return back();
        else{

            $guide=Guide::find($request->id);
            $guide->guide_lastname=$request->guide_lastname;
            $guide->guide_firstname=$request->guide_firstname;
            $guide->guide_gender=$request->guide_gender;
            $guide->guide_age=$this->toNullableNumber($request->guide_age);
            $guide->guide_nationality=$request->guide_nationality;
            $guide->guide_country=$request->guide_country;
            $guide->guide_email=$request->guide_email;
            $guide->guide_whatsapp=$request->guide_whatsapp;
            $guide->guide_languages=$this->toArray($request->guide_languages);
            $guide->guide_bio=$request->guide_bio;
            $guide->guide_experience_years=$this->toNullableNumber($request->guide_experience_years);
            $guide->guide_specialties=$this->toArray($request->guide_specialties);
            $guide->guide_has_certification=$request->has('guide_has_certification');
            $guide->guide_cities=$this->toArray($request->guide_cities);
            $guide->guide_tourist_sites=$this->toArray($request->guide_tourist_sites);
            $guide->guide_services=$this->toArray($request->guide_services);
            $guide->guide_rate=$this->toNullableNumber($request->guide_rate);
            $guide->guide_availability=$request->guide_availability;

            if($request->guide_certification_file!=null){
                $guide->guide_certification_file=getRandomString(30)."cert";
            }

            if($request->guide_photo!=null){
                $guide->guide_photo="photo";
            }

            $guide->save();

            if($request->guide_certification_file!=null){
                $request->file('guide_certification_file')->StoreAs('public/Guides',$guide->guide_certification_file.".jpg");
            }

            if($request->guide_photo!=null){
                $request->file('guide_photo')->StoreAs('public/Guide_'.$guide->id,"photo.jpg");
            }

            $guides=DB::table('guides')
            ->where('guide_user', Auth::user()->id)
            ->where('id', $guide->id)
            ->get();

            $c=$guides[0];
        }

        if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
        {
            $guides=DB::table('guides')
            ->where('guides.guide_status','!=','Deleted')
            ->orderBy('guides.id', 'desc')
            ->get();
        }
        else{
            $guides=DB::table('guides')
            ->where('guide_status','!=','Deleted')
            ->where('guide_user',Auth::user()->id)
            ->orderBy('id', 'desc')
            ->get();
        }
        return view('pages.list-guides',['guides' => $guides,'success' => 'Le guide a été mis à jour avec succès!']);
    }

    public function delete(Request $request)
    {
        $guide=Guide::find($request->id);
        if((Auth::user()->role=="admin" or Auth::user()->role=="logistique") and $guide)
        {
            $guide->guide_status="Deleted";
            $guide->save();

            if(Auth::user()->role=="admin" or Auth::user()->role=="logistique")
            {
                $guides=DB::table('guides')
                ->where('guides.guide_status','!=','Deleted')
                ->orderBy('guides.id', 'desc')
                ->get();
            }
            else{
                $guides=DB::table('guides')
                ->where('guide_status','!=','Deleted')
                ->where('guide_user',Auth::user()->id)
                ->orderBy('id', 'desc')
                ->get();
            }
            return view('pages.list-guides',['guides' => $guides,'success' => 'Le guide a été supprimé avec succès!']);
        }
        else
            return redirect('/list-guides');
    }

    public function publish(Request $request)
    {
        $guide=Guide::find($request->id);
        if((Auth::user()->role=="admin" or Auth::user()->role=="logistique") and $guide)
        {
            $guide->guide_status="Published";
            $guide->save();

            $users=array();
            array_push($users,Auth::user()->email);
            array_push($users,$guide->guide_email);
            array_push($users,env('ADMIN_EMAIL'));
            array_push($users,env('LOGISTIQUE_EMAIL'));

            $guides=DB::table('guides')
            ->where('guides.guide_status','!=','Deleted')
            ->orderBy('guides.id', 'desc')
            ->get();

            try{
                Mail::to($users)->bcc($users)->queue(new PublishGuide($guide));
            }
            catch (\Exception $e) {
                return view('pages.list-guides',['guides' => $guides, 'err' => 'Le guide a été publié avec succès!\n Mais impossible d\'envoyer le mail!']);
            }

            return view('pages.list-guides',['guides' => $guides,'success' => 'Le guide a été publié avec succès!']);
        }
        else
            return redirect('/list-guides');
    }
}
