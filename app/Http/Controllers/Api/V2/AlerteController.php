<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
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
        $alerte->alerte_telephone=$request->alerte_telephone;
        //$alerte->alerte_date=date('Y-m-d H:i:s');
        $alerte->alerte_status="Pending";

        $alerte->alerte_date=date_create($request->alerte_date);

        

        try{
            $alerte->save();
            //var_dump($alerte);die();
            Mail::to($request->alerte_email)->bcc($request->alerte_email)->queue(new Al($alerte));
        }
        catch(Exception $e){
            return response()->json('Echec d\'enregistrement d\'alerte ',200);
        }
        return response()->json('L\'alerte a été ajoutée avec succès',200);
    }

    public function list(Request $request)
    {
        $alertes=Alerte::where('email',Auth::user()->email)->where('alerte_status','!=','Stopped')->get();
        return response()->json($alertes,200);
    }


    // Confirmation de l'alerte
    public function confirm(Request $request)
    {
        $alerte=Alerte::where('id',$request->alerte_id)
        ->where('alerte_email',Auth::user()->email)->get();
        if($alerte)
        {
        $alerte=$alerte[0];
            if($alerte->alerte_email==Auth::user()->email)
            {
                // CONFIRMATION DE L'   ALERTE
                $alerte->alerte_status="Confirmed";
                $alerte->save();
                return response()->json('L\'alerte a été confirmée avec succès!',200);
            }
        }
        return response()->json('Vous n\'avez pas le droit sur cette opération!',403);
    }

    // Stopper l'alerte
    public function stop(Request $request)
    {
        $alerte=Alerte::where('id',$request->alerte_id)
        ->where('alerte_email',Auth::user()->email)->get();

        if($alerte)
        {
            $alerte=$alerte[0];
            if($alerte->alerte_email==Auth::user()->email)
            {
                // CONFIRMATION DE L'   ALERTE
                $alerte->alerte_status="Stopped";
                $alerte->save();
                return response()->json('L\'alerte a été stoppée avec succès!',200); 
            }
        }
        return response()->json('Vous n\'avez pas le droit sur cette opération!',403);   
    }
}
