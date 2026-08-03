<?php

namespace App\Http\Controllers\Firebase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
//use PushNotification;


class UserController extends Controller
{

    /**
     * Connection to firebase database
     */
    public function connect()
    {
        $firebase = (new Factory)
                    ->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')))
                    ->withDatabaseUri(env("FIREBASE_DATABASE_URL"));
                    
        return $firebase->createDatabase();
    }

    public function index()
    {
        $users = $this->connect()->getReference('users')->getSnapshot()->getValue();

        // Envoi de notification

        $deviceToken = 'device_token';

        /*PushNotification::setService('fcm')
                ->setMessage(['key' => 'value'])
                ->setDevicesToken([$deviceToken])
                ->send();*/


        return view('pages.firebase.user-list')->with([
            'users' => $users
        ]);
    }

    public function create()
    {
        return view('pages.firebase.user-form')->with([
            'id' => null
        ]);
    }

    public function store(Request $request)
    {
        $this->connect()->getReference('users')->push($request->except(['_token']));
        return redirect()->route('users.index');
    }

    public function edit($id)
    {
        $user = $this->connect()->getReference('users')->getChild($id)->getValue();

        return view('pages.firebase.user-form')->with([
            'user' => $user,
            'id' => $id
        ]);
    }

    public function update($id, Request $request)
    {
        $this->connect()->getReference('users/' . $id)->update($request->except(['_token', '_method']));
        return redirect()->route('users.index');
    }

    public function destroy($id)
    {
        $this->connect()->getReference('users/' . $id)->remove();
        return back();
    }
}