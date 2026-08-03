<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Alerte;
use App\Mail\Alerte as Al;
use App\Mail\AlerteAssurance;
use App\Mail\AlerteVisite;

class AlerteController extends Controller
{
    // FONCTION POUR AJOUTER UNE ALERTE
    public function add(Request $request)
    {
        $alerte=new Alerte();

        $alerte->alerte_name=$request->alerte_name;
        $alerte->alerte_car_informations=$request->alerte_car_informations;
        $alerte->alerte_email=$request->alerte_email;
        $alerte->alerte_type=$request->alerte_type;
        $alerte->alerte_telephone=$request->telephone;
        $alerte->alerte_date=$request->alerte_date;
        $alerte->alerte_status="Pending";

        $alerte->save();

        try{
            Mail::to($request->alerte_email)->bcc($request->alerte_email)->queue(new Al($alerte));
        }
        // si le try ne marche pas > exception ici
        catch (Exception $e) {
            return view('alerte',['err' => 'L\'alerte a été enregistrée! Mais une erreur est survenue lors de l\'envoi du mail!']);
        }
//
        return view('alerte',['success' => 'L\'alerte a été enregistrée avec succès veuillez bien confirmer dans votre boîte mail!']);
    }

    // Confirm
    public function confirm(Request $request)
    {
        $alerte=Alerte::find($request->alerte_id/strlen($request->alerte_email));

        if($alerte)
        {
            if($alerte->alerte_email==$request->alerte_email)
            {
                // CONFIRMATION DE L'   ALERTE
                $alerte->alerte_status="Confirmed";
                $alerte->save();
                return view('alerte',['success' => 'L\'alerte a été confirmée avec succès!']);
            }


        }
        return view('alerte',['err' => 'Vous n\'avez pas le droit sur cette opération!']);
    }

    // Stop
    public function stop(Request $request)
    {

        $alerte=Alerte::find($request->alerte_id/strlen($request->alerte_email));

        if($alerte)
        {
            if($alerte->alerte_email==$request->alerte_email)
            {
                // CONFIRMATION DE L'   ALERTE
                $alerte->alerte_status="Stopped";
                $alerte->save();
                return view('alerte',['success' => 'L\'alerte a été stoppée avec succès!']); 
            }
        }
        return view('alerte',['err' => 'Vous n\'avez pas le droit sur cette opération!']);
       
    }
}
