<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
use Illuminat\Support\Facades\Validator;


use App\Mail\SupportMail;



class SupportController extends Controller
{

    // Formulaire de demande d'assistance
    public function form()
    {
        return view('support');
    }


    // LA FONCTION L' ENVOI DE DEMANDE D'ASSISTANCE
    public function send(Request $request)
    {
        try {
            $validation = $request->validate([
                "message" => 'required',
                "objet" => 'required',
                "nom" => 'required',
                "urgence" => 'required',
                "telephone" => 'required',
                "email_address" => 'required|email',
            ]);

            if($validation)
            {
                $users=array();
                array_push($users,env('ADMIN_EMAIL'));
                array_push($users,env('SUPPORT_EMAIL'));


                $m = ["objet" => $request->objet,
                    "nom" => $request->nom,
                    "message" => $request->message,
                    "urgence" => $request->urgence,
                    "email_address" => $request->email_address,
                    "telephone" => $request->telephone,
                ];

                //var_dump($m['objet']);die();

                //  LA FONCTION ÖUJR L4ENVOI DU MAIL
                Mail::to($users)->bcc($users)->queue(new SupportMail($m));


            }
        }
        catch (Exception $e) {
            return view('support',['err' => 'Une erreur est survenue lors de l\'envoi de votre message, patientez puis réessayez!']);
        }
        return view('support',['success' => 'Votre message a été transmis avec succès, patientez pendant que nos équipes traitent votre requête.']);

    }
}
