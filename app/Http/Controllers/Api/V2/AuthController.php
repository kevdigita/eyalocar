<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Role;
use App\Models\User;
use App\Models\Client;

use App\Mail\PinMail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        try {
            $input=$request->all();

            $validator=Validator::make( $input,[
                'username' => 'required|string',
                'lastname' => 'required|string',
                'firstname' => 'required|string',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'type_identifier' => 'required|string',
                'identifier' => 'required|string',
                'city' => 'required|string',
                'address' => 'required|string',
                'phone_number' => 'required|string'
            ]
            );
            if($validator->fails())
            {
                return response()->json([
                        "errors" => $validator->errors()
                    ],422
                );
            }

            $user=User::create($request->only([
                'username',
                'lastname',
                'firstname',
                'email',
                'password',
                'type_identifier',
                'identifier',
                'city',
                'address',
                'phone_number'
            ]));


            if(!Auth::attempt(["email"=> $request->email, "password" => $request->password]))
            {
                return response()->json([
                        "errors" => $validator->errors()
                    ],401
                );
            }
            // INSERTION DU ROLE ET APPLICATION
            $user->role="staff";
            $user->save();

            //
            $user=User::where('email',$request->email)->first();
            $user->token=$user->createToken('eyalocarv2')->plainTextToken;

            return response()->json($user,200);

        } catch (\Throwable $th) {
            return response()->json([
                    "message" => $th->getMessage(),
                ],500
            );
        }

    }

    public function login(Request $request)
    {
        // PHOTO DE PROFIL ET ABOUT AJOUTABLE APRES
        try {
            $input=$request->all();
            $validator=Validator::make( $input, [
                'email' => 'required|email',
                'password' => 'required|min:6',
                'device_token' => 'nullable']
            );
            if($validator->fails())
            {
                return response()->json([
                        "message" => "Erreur de validation!",
                        "errors" => $validator->errors()
                    ],422
                );
            }
            if(!Auth::attempt($request->only(['email','password'])))
            {
                return response()->json([
                        "errors" => $validator->errors()
                    ],401
                );
            }
            // ENREGISTREMENT DU  DEVICE TOKEN
            $user=User::where('email',$request->email)->first();
            $user->device_token = $request->device_token ?? "1234567890";
            $user->save();

            $user->token=auth()->user()->createToken('eyalocarv2')->plainTextToken;
            return response([$user],200);

        } catch (\Throwable $th) {
            return response()->json(["message" => $th->getMessage()],500);
        }
    }

    public function logout()
    {
        auth()->user()->tokens()->delete();
        return response()->json(['message' => 'Déconnecté avec succès!'],200);
    }

    public function profile(Request $request)
    {
        return response()->json($request->user(),200);
    }

    // POUR MISE A JOUR DU PROFILE
    public function edit_profile(Request $request)
    {
        try {
            $input=$request->all();

            $validator=Validator::make( $input,[
                'username' => 'string',
                'lastname' => 'string',
                'firstname' => 'string',
                'password' => 'min:6',
                'type_identifier' => 'string',
                'identifier' => 'string',
                'city' => 'string',
                'address' => 'string',
                'phone_number' => 'string'
            ]
            );
            if($validator->fails())
            {
                return response()->json(["errors" => $validator->errors()],422);
            }

            // MIS A JOUR
            $request->user()->update($input);

            return response()->json(["message" => "Utilisateur modifié avec succès!",],200);


        } catch (\Throwable $th) {
            return response()->json(["message" => $th->getMessage()],500);
        }
    }

    // MISE A JOUR D'UN MOT DE PASSE
    public function reset_password(Request $request)
    {
        $input=$request->all();

        $validator=Validator::make( $input,[
            'email' => 'required',
            'pin' => 'required',
            'new_password' => 'required|min:6|confirmed',
            'new_password_confirmation' => 'required|min:6'] );

        if($validator->fails())
        {
            return response()->json(["errors" => $validator->errors()],422);
        }
        else{
            $users=User::where('email',$request->email)->where('pin',$request->pin)->get();
            if(count($users)>0)
            {
                $user=User::find($users[0]->id);
                $user->password=$request->new_password;
                $user->save();

                return response()->json("le mot de passe a été réinitialisé avec succès!",200);
            }else{
                return response()->json(["message" => "Cet enregistrement n'existe pas dans notre registre!"],422);
            }
        }

    }


     // REINITIALISATION DE MOT DE PASSE ET ENVOI DE PIN
     public function reset_pin(Request $request){
        $input=$request->all();

        $validator=Validator::make( $input,['email' => 'required']);

        if($validator->fails())
        {
            return response()->json(["data"=>
                [
                    "status" => false,
                    "message" => "Erreur de validation!",
                    "errors" => $validator->errors()
                ]],422
            );
        }
        else{
            $users=User::where('email',$request->email)->get();

            if(count($users)>0)
            {
                $user=User::find($users[0]->id);

                $user->pin = '';
                $length = 6; // Change the length as needed

                for ($i = 0; $i < $length; $i++) {
                    $user->pin .= mt_rand(0, 9);
                }
                //$user->pin=Str::random(6);
                $user->save();
                //var_dump($user);die();

                // ENVOI PAR EMAIL DU CODE
                $c=['email'=>$user->email,'pin'=>$user->pin];

                // ENVOI DE MAIL
                $u=array();
                array_push($u,$user->email);
                try{
                    Mail::to($u)->bcc($u)->queue(new PinMail($c));
                    return response()->json(["Consultez votre boîte email pour
                    récupérer le code réinitialisation nécessaire à la réinitialisation de votre mot de passe!"],200);
                }
                // si le try ne marche pas > exception ici
                catch (Exception $e) {
                    return response()->json(["Erreur lors de l'envoi du mail!"],200);
                }

            }else{
                return response()->json(["data"=>
                [
                    "status" => false,
                    "message" => "Cette adresse email n'existe pas dans notre registre!"
                ]],422);
            }
        }
    }
}
