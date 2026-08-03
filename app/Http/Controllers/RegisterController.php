<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


// use App\Http\Requests\RegisterRequest;
use App\Models\User;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $a)
    {
       $attributes = request()->validate([
    'choix' => 'required',
    'email' => 'required|email|max:255|unique:users,email',
    'password' => 'required|min:8|max:255',
    'terms' => 'required'
]);

// Ajouter username avec la valeur de email
$attributes['username'] = $attributes['email'];

$user = User::create($attributes);


        $user->identifier=$a->identifier;
        $user->type_identifier=$a->type_identifier;
        $user->firstname=$a->firstname;
        $user->lastname=$a->lastname;
        $user->city=$a->city;
        $user->phone_number=$a->phone_number;
        $user->address=$a->address;
        $user->about=$a->about;

        if($a->choix==2)
        $user->role="staff";
        else
        $user->role="client";

        $user->save();
        // CONNEXION
        auth()->login($user);

        //
        $fb=DB::table('feedback')
        ->leftJoin('users','users.id','=','feedback.feedback_user')
        ->select('users.lastname','users.firstname','feedback.feedback_content')
        ->where('feedback.feedback_status','Published')
        ->orderBy('feedback.id', 'desc')
        ->limit(3)
        ->get();

       // return view('index');
        return view('index', ['fb' => $fb,'success' => 'Votre compte a été créé avec succès!']);
    }
}
