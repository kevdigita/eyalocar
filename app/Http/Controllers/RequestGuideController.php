<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\RequestGuide;
use App\Models\RRGuide;
use App\Models\Guide;

use App\Mail\RequestGuideMail;


class RequestGuideController extends Controller
{
    // LA FONCTION LISTE
    public function index()
    {
        $requestguides=DB::table('request_guides')->leftJoin('users','users.id','=','request_guides.user_id')
        ->orderby("created_at",'desc')
        ->select('request_guides.*','users.firstname', 'users.lastname','users.email','users.phone_number','users.city','users.address')
        ->get();

        return view('pages.list-requestguides',['requestguides' => $requestguides]);
    }

    // LA FONCTION VIEW
    public function view(Request $request)
    {
        $requestguides=DB::table('request_guides')->leftJoin('users','users.id','=','request_guides.user_id')
        ->where('request_guides.id','=',$request->request_id)
        ->select('request_guides.*','users.firstname',
        'users.lastname','users.email','users.phone_number','users.city','users.address')
        ->get();

        if(count($requestguides)>0)
        {
            $requestguide=$requestguides[0];

            $rrguides = DB::table('r_r_guides')->leftJoin('guides','guides.id','=','r_r_guides.guide_id')
            ->where('r_r_guides.request_id','=',$request->request_id)
            ->get();

            // GUIDES CANDIDATS SELON LES CRITERES DE LA DEMANDE
            $query = Guide::where('guide_status','Published');

            if($requestguide->country)
                $query->where('guide_country', $requestguide->country);

            if($requestguide->language)
                $query->whereJsonContains('guide_languages', $requestguide->language);

            if($requestguide->service_type)
                $query->whereJsonContains('guide_services', $requestguide->service_type);

            if($requestguide->city)
                $query->whereJsonContains('guide_cities', $requestguide->city);

            if($requestguide->experience_min)
                $query->where('guide_experience_years','>=',$requestguide->experience_min);

            $guides = $query->get();

            return view('pages.view-requestguides',['requestguide'=>$requestguide,'rrguides'=>$rrguides,'guides'=>$guides]);
        }
        else
        return view('pages.erreurs.404');
    }
}
