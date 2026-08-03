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
use App\Models\Setting;
use App\Models\User;


class SettingController extends Controller
{
    public function get(Request $request)
    {
        $settings=Setting::orderby('id','asc')->get();
        $setting=$settings[0];    // RETOUR DES INFORMATIONs
        return response()->json($setting,200);
    }
}