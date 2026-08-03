<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\Car;
use App\Models\Category;
use App\Models\User;


class ClientController extends Controller
{
    // AFFICHER LA LISTE DES UTILISATEURS
    public function list()
    {
        $clients=User::where('role','client')->get();
        $staffs=User::where('role','staff')->get();

        if(Auth::user()->role=="admin" or Auth::user()->role=="commercial")
        return view('pages.list-users',['clients' => $clients, 'staffs' => $staffs]);
        else
        return abort(404);
    }
}
