<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Password;

use App\Models\User;

class LoginController extends Controller
{
    /**
     * Display login page.
     *
     * @return Renderable
     */
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        //var_dump($request);die();
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'device_token' => ['nullable'],
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            // MISE 0  JOUR DU  DEVICETOKEN
            $user=User::find(Auth::user()->id);
            $user->device_token=$request->device_token;
            $user->save();
            if(Auth::user()->role!="staff")
                {
            return redirect()->intended('dashboard');

                }
                else
                {
                    return redirect()->intended('/');
                }
        }

        return back()->withErrors([
            'email' => 'Les informations d\'identification fournies ne correspondent pas à nos enregistrements.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
