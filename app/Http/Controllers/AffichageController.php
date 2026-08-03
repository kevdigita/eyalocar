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
use App\Models\Feedback;
use App\Models\Category;
use App\Models\Guide;
use App\Models\GuideReview;
use App\Mail\ContactMail;


class AffichageController extends Controller
{
    public function index(Request $request)
    {
        $fb=DB::table('feedback')
        ->leftJoin('users','users.id','=','feedback.feedback_user')
        ->select('users.lastname','users.firstname','feedback.feedback_content','users.id','users.photo')
        ->where('feedback.feedback_status','Published')
        ->orderBy('feedback.id', 'desc')
        ->limit(3)
        ->get();

       // return view('index');
        return view('index', ['fb' => $fb]);
    }

    public function about(Request $request)
    {
        return view('about');
    }

    public function termsWhatsApp()
    {
        return view('whatsapp-terms', [
            'lastUpdated' => '4 avril 2026',
            'version'     => '1.0',
            'appUrl'      => config('app.url'),
            'contactEmail'=> config('mail.from.address', 'contact@eyalocar.com'),
        ]);
    }

    //  LES POLITIQUES
    public function policyone(Request $request){return view('policyone');} // POLITIQUE DE CONFIDENTIALITE
    public function policytwo(Request $request){return view('policytwo');} // POLITIQUE D'UTILISATION
    public function policythree(Request $request){return view('policythree');} // POLITIQUE DE COOKIES
    public function policyfour(Request $request){return view('policyfour');} // MENTIONS LEGALES ET CGU

    public function policy_one(Request $request){return view('policy-one');} // POLITIQUE DE CONFIDENTIALITE
    public function policy_two(Request $request){return view('policy-two');} // POLITIQUE D'UTILISATION
    public function policy_three(Request $request){return view('policy-three');} // POLITIQUE DE COOKIES
    public function policy_four(Request $request){return view('policy-four');} // MENTIONS LEGALES ET CGU


    public function contact(Request $request)
    {
        $state=0;
        if($request->nom and $request->message and $request->telephone and $request->email)
        {
            $state=1;
            $users=array();
            array_push($users,env('ADMIN_EMAIL'));
            //Mail::to($users)->bcc($users)->queue(new ContactMail($request->all()));

            return view('contact', ['state' => $state]);

        }
        else
        return view('contact', ['state' => $state]);
    }



    // FOURMULAIRE DE RECHERCHE DE VEHICULE
    public function search_form(Request $request)
    {
        // Liste des catégories
        $categories=DB::table('categories')->where('category_status','!=','Deleted')
            ->get();
        //LE CONTROLE
        if($request->category_id)
        return view('cars',['category_id' => $request->category_id,'categories' => $categories]);
        else
        return view('cars',['categories' => $categories]);
    }

    public function search_cars(Request $request)
    {
        $cars = DB::table('cars')
        ->leftJoin('categories', 'categories.id', '=', 'cars.car_category')
        ->select('cars.id', 'cars.car_name', 'cars.car_status','cars.car_features', 'cars.car_price', 'categories.category_name', 'cars.car_exterior_img', 'cars.car_reg_no')
        ->where([
            ['cars.car_status', '=', 'Available'],
            ['cars.car_owner', '=', 67],
            ['categories.id', '=', $request->category_id],
            ['cars.car_year', '<=', $request->year_maximum],
            ['cars.car_year', '>=', $request->year_minimum] // Use >= instead of <= for the minimum year
        ])
        ->orWhere([
            ['cars.car_status', '=', 'Hired'],
            ['cars.car_owner', '=', 67],
            ['categories.id', '=', $request->category_id],
            ['cars.car_year', '<=', $request->year_maximum],
            ['cars.car_year', '>=', $request->year_minimum] // Use >= instead of <= for the minimum year
        ])
        ->orderBy('cars.id', 'desc')
        ->get();

        //var_dump($cars);die();

        $categories=DB::table('categories')->where('category_status','!=','Deleted')
            ->get();

        return view('cars',['cars' => $cars,'categories' => $categories]);
    }

    public function category(Request $request)
    {
        $cars = DB::table('cars')
        ->leftJoin('categories', 'categories.id', '=', 'cars.car_category')
        ->select('cars.id', 'cars.car_name', 'cars.car_status','cars.car_features', 'cars.car_price', 'categories.category_name', 'cars.car_exterior_img', 'cars.car_reg_no')
        ->where([
            ['cars.car_status', '=', 'Available'],
            ['cars.car_owner', '=', 67],
            ['categories.id', '=', $request->category_id]
        ])
        ->orWhere([
            ['cars.car_status', '=', 'Hired'],
            ['cars.car_owner', '=', 67],
            ['categories.id', '=', $request->category_id]
        ])
        ->orderBy('cars.id', 'desc')
        ->get();

        //var_dump($cars);die();

        $categories=DB::table('categories')->where('category_status','!=','Deleted')
            ->get();

        return view('cars',['cars' => $cars,'categories' => $categories]);
    }

    public function cars(Request $request)
    {
        $cars = DB::table('cars')
        ->leftJoin('categories', 'categories.id', '=', 'cars.car_category')
        ->select('cars.id', 'cars.car_name', 'cars.car_status','cars.car_features', 'cars.car_price', 'categories.category_name', 'cars.car_exterior_img', 'cars.car_reg_no')
        ->where([
            ['cars.car_status', '=', 'Available'],
            ['cars.car_owner', '=', 67]
        ])
        ->orWhere([
            ['cars.car_status', '=', 'Hired'],
            ['cars.car_owner', '=', 67]
        ])
        ->orderBy('cars.id', 'desc')
        ->get();

        //var_dump($cars);die();

        $categories=DB::table('categories')->where('category_status','!=','Deleted')
            ->get();

        return view('cars',['cars' => $cars,'categories' => $categories]);
    }

    public function view_car(Request $request)
    {
        $cars=DB::table('cars')
            ->leftJoin('categories','categories.id','=','cars.car_category')
            ->select('cars.*','categories.category_name')
            ->where([['cars.id', $request->car_id],['cars.car_owner', '=', 67]])
            ->get();


        $car=array();

        if(count($cars)>0)
        {
            $car=$cars[0];
            // VERIFICATION DU STATUT DU VEHICULE AVANT AFFICHAGE
            if($car->car_status=="Hired" or $car->car_status=="Available")
            {
                $categories=DB::table('categories')->where('category_status','!=','Deleted')
                ->get();

                return view('view_car',['car' => $car,'categories' => $categories]);
            }
            else
            return abort(404);
        }
        else
            return abort(404);

    }

    public function alerte_assurance(Request $request)
    {
        return view('alertea');
    }

    public function alerte_visite(Request $request)
    {
        return view('alertev');
    }

    public function alerte(Request $request)
    {
        return view('alerte');
    }

    // FONCTION POUR LA PRESENETATTION DE LA PAGE CHAUFFEUR PROFESSIONNEL
    public function chauffeur(Request $request)
    {
        return view('chauffeur');
    }

    public function conducteur(Request $request)
    {
        return view('conducteur');
    }

    public function list_conducteur(Request $request)
    {
        $vb=DB::table('drivers')->select('id','driver_year','driver_type','driver_city','driver_photo')
        ->where('driver_type','Permis B')->where('driver_status','Published')->get();

        $vc=DB::table('drivers')->select('id','driver_year','driver_type','driver_city','driver_photo')
        ->where('driver_type','Permis C')->where('driver_status','Published')->get();

        $vd=DB::table('drivers')->select('id','driver_year','driver_type','driver_city','driver_photo')
        ->where('driver_type','Permis D')->where('driver_status','Published')->get();


        return view('list-conducteur',['vb' => $vb,'vc' => $vc,'vd' => $vd]);
    }

    public function guide(Request $request)
    {
        return view('guide');
    }

    public function list_guide(Request $request)
    {
        $query = Guide::where('guide_status', 'Published');

        if($request->country)
            $query->where('guide_country', $request->country);

        if($request->city)
            $query->whereJsonContains('guide_cities', $request->city);

        if($request->tourist_site)
            $query->whereJsonContains('guide_tourist_sites', $request->tourist_site);

        if($request->language)
            $query->whereJsonContains('guide_languages', $request->language);

        if($request->guide_nationality)
            $query->where('guide_nationality', $request->guide_nationality);

        if($request->service_type)
            $query->whereJsonContains('guide_services', $request->service_type);

        if($request->experience_min)
            $query->where('guide_experience_years', '>=', $request->experience_min);

        $guides = $query->orderBy('id', 'desc')->get();

        return view('list-guide', ['guides' => $guides]);
    }

    public function guide_profile($id)
    {
        $guide = Guide::where('guide_status', 'Published')->where('id', $id)->first();

        if(!$guide)
            return view('pages.erreurs.404');

        $reviews = $guide->reviews()->leftJoin('users','users.id','=','guide_reviews.user_id')
        ->select('guide_reviews.*','users.firstname','users.lastname')
        ->orderBy('guide_reviews.id','desc')
        ->get();

        return view('guide-profile', ['guide' => $guide, 'reviews' => $reviews]);
    }

    public function tarif(Request $request)
    {
        $categories=DB::table('categories')->where('category_status','!=','Deleted')->get();
        return view('tarif',['categories' => $categories]);
    }
}
