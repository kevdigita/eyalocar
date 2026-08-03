<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


use App\Models\User;
use App\Models\Setting;


class SettingController extends Controller
{
    // LA FONCTION 
    public function update(Request $request)
    {
        if(Auth::user()->role!="staff")
        {
            $settings=Setting::orderby('id','asc')->get();
            if(count($settings)>0)
            {
                $setting = Setting::find($settings[0]->id);
                $setting->minimum_paiement = $request->minimum_paiement;
                //$setting->limite_bonus = $request->limite_bonus;
               // $setting->expiration_bonus = $request->expiration_bonus;
                $setting->pourcentage_bonus = $request->pourcentage_bonus;
                $setting->allow_bonus = $request->allow_bonus;
                $setting->save();
            }
            else
               return view('pages.erreurs.404');


            $settings=Setting::orderby('id','asc')->get();
            $setting=$settings[0];
            // SORTIE NORMALE
            return view('pages.form-settings',['setting' => $setting, 'success' => 'Les paramètres ont été mis à  jour avec succès!' ]);
        } 
        // LA SORTIE D'ERREURS
        return view('pages.erreurs.404');
    } 

    // AFFICHAGE DES PARAMETRES

    public function show(Request $request)
    {
        if(Auth::user()->role!="staff")
        {
            $settings=Setting::orderby('id','asc')->get();
            $setting='';
            if(count($settings)>0)
            {
                $setting=$settings[0];
            }

            // SORTIE NORMALE
            return view('pages.form-settings',['setting' => $setting ]);
        } 
        // LA SORTIE D'ERREURS
        return view('pages.erreurs.404');
    }  
}
