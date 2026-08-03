<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserProfileController extends Controller
{
    public function show()
    {
        return view('pages.user-profile');
    }

    public function update(Request $request)
    {
        $attributes = $request->validate([
            'username' => ['required','max:255', 'min:2'],
            'firstname' => ['max:100'],
            'lastname' => ['max:100'],
            'email' => ['required', 'email', 'max:255',  Rule::unique('users')->ignore(auth()->user()->id),],
            'address' => ['max:100'],
            'city' => ['max:100'],
            'phone_number' => ['max:100'],
            'type_identifier' => ['max:100'],
            'identifier' => ['max:100'],
            'about' => ['max:255'],
            'photo' =>'image|max:10240',
        ]);

        $img="";

        if($request->photo!=null or auth()->user()->photo!=null){
            $img="photo";
        }

        if($request->photo!=null){
            $path1=$request->file('photo')->StoreAs('public/User_'.auth()->user()->id,"photo.jpg");
        }


        auth()->user()->update([
            'username' => $request->get('username'),
            'firstname' => $request->get('firstname'),
            'lastname' => $request->get('lastname'),
            'email' => $request->get('email') ,
            'address' => $request->get('address'),
            'city' => $request->get('city'),
            'phone_number' => $request->get('phone_number'),
            'type_identifier' => $request->get('type_identifier'),
            'identifier' => $request->get('identifier'),
            'about' => $request->get('about'),
            'photo' => $img
        ]);
        
        return back()->with('success', 'Profil mis à jour avec succès');
    }

    // METTRE A JOUR LE DEVICE TOKEN
    public function updateDeviceToken(Request $request)
    {
        $user = User::find(auth()->id()); // Adjust this to get the authenticated user

        if ($user) {
            $user->device_token = $request->input('device_token');
            $user->save();

            return response()->json(['message' => 'Device token updated successfully']);
        } else {
            return response()->json(['error' => 'User not found'], 404);
        }
    }
}
