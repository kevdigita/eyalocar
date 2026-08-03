<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\AccountMail;




class AccountController extends Controller
{
    // LISTER LES URGENCES
    public function show()
    { 
        return view('auth.delete-account');
    }


    public function send(Request $request)
    {
        $rules = array('email' => 'required|email');
    
        // Verificatiton de la validation
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails())
            return back()->withInput(['err' => "Erreur"]);
            
        $users=array();
        array_push($users,env('ADMIN_EMAIL'));
        array_push($users,$request->email);
        $c=array('email'=>$request->email);
        
        // ENVOI DE MAIL A l'utilisateur
        try{
            Mail::to($users)->bcc($users)->queue(new AccountMail($c));
        }
        // si le try ne marche pas > exception ici
        catch (Exception $e) {
        } 
        return view('auth.delete-account',['success' => "Votre demande a été envoyée. Patientez pendant que le support traite votre requête!"]);
    }
}
