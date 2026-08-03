<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Role;
use App\Models\User;
use App\Models\Client;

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
                return response()->json(["data"=> 
                    [
                        "status" => false,
                        "message" => "Erreur de validation!",
                        "errors" => $validator->errors()
                    ]],422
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
                return response()->json(["data"=> 
                    [
                        "status" => false,
                        "message" => "Email ou mot de passe incorrect!",
                        "errors" => $validator->errors()
                    ]],401
                );
            }
            // INSERTION DU ROLE ET APPLICATION
            $user->role="staff";
            $user->save();
            
            // 
            $user=User::where('email',$request->email)->first();

            $fb=DB::table('feedback')
            ->leftJoin('users','users.id','=','feedback.feedback_user')
            ->select('users.lastname','users.firstname','feedback.feedback_content')
            ->where('feedback.feedback_status','Published')
            ->orderBy('feedback.id', 'desc')
            ->limit(3)
            ->get();


            return response()->json(["data"=> [
                "status"=>true,
                "message" => "Utilisateur connecté avec succès!",
                "user" => $user,
                    "token"=>$user->createToken('auth_user')->plainTextToken,
                    "token_type"=>"Bearer",
                    "feedbacks"=> $fb,
                
            ]],200);


        } catch (\Throwable $th) {
            return response()->json(["data"=> 
                [
                    "status" => false,
                    "message" => $th->getMessage(),
                ]],500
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
                'password' => 'required|min:6']
            );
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
            if(!Auth::attempt($request->only(['email','password'])))
            {
                return response()->json(["data"=> 
                    [
                        "status" => false,
                        "message" => "Email ou mot de passe incorrect!",
                        "errors" => $validator->errors()
                    ]],401
                );
            }
            $user=User::where('email',$request->email)->first();

            return response()->json(["data"=>[
                "user" => $user,
                "status"=>true,
                "message" => "Utilisateur connecté avec succès!",
                    "token"=>$user->createToken('auth_user')->plainTextToken,
                    "token_type"=>"Bearer",
            ]],200);


        } catch (\Throwable $th) {
            return response()->json(["data"=> 
                [
                    "status" => false,
                    "message" => $th->getMessage(),
                ]],500
            );
        }   
    }

    public function logout()
    {
        auth()->user()->tokens()->delete();
        return response()->json(["data"=> [
            'message' => 'Déconnecté avec succès!',
        ]],200);
    }

    public function profile(Request $request)
    {
        return response()->json(["data"=> 
            [
                "status" => true,
                "user" => $request->user(),
            ]],200
        );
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
                'email' => 'email|unique:users,email',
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
                return response()->json(["data"=> 
                    [
                        "status" => false,
                        "message" => "Erreur de validation!",
                        "errors" => $validator->errors()
                    ]],422
                );
            }
            
            // MIS A JOUR
            $request->user()->update($input);

            return response()->json(["data"=> [
                "status"=>true,
                "message" => "Utilisateur modifié avec succès!",
            ]],200);


        } catch (\Throwable $th) {
            return response()->json(["data"=> 
                [
                    "status" => false,
                    "message" => $th->getMessage(),
                ]],500
            );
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
            return response()->json(["data"=> 
                [
                    "status" => false,
                    "message" => "Erreur de validation!",
                    "errors" => $validator->errors()
                ]],422
            );
        }    
        else{
            $users=User::where('email',$request->email)->where('pin',$request->pin)->get();
            if(count($users)>0)
            {
                $user=User::find($users[0]->id);
                $user->password=$request->new_password;
                $user->save();
                
                return response()->json(["le mot de passe a été réinitialisé avec succès!"],200);
            }else{
                return response()->json(["data"=> 
                [
                    "status" => false,
                    "message" => "Cet enregistrement n'existe pas dans notre registre!"
                ]],422);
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
                $user->pin=Str::random(6);
                $user->save();
                // ENVOI PAR EMAIL DU CODE
                $c=['email'=>$user->email,'pin'=>$user->pin];

                // ENVOI DE MAIL
                $u=array();
                array_push($u,$user->email);
                try{
                    Mail::to($u)->bcc($u)->queue(new PinMail($c));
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
