<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Car;
use App\Models\Category;
use App\Models\RequestCar;
use App\Models\RequestDriver;
use App\Models\Livraison;
use App\Models\Livreur;

class HomeController extends Controller
{
    // -------------------------------------------------------
    // NOTIFICATIONS (badge menu)
    // -------------------------------------------------------
    public function notifications()
    {
        $a = RequestCar::where('status', 'Pending')->count();
        $b = RequestDriver::where('status', 'Pending')->count();
        $c = Livraison::where('status', 'pending')->count(); // livraisons non assignées

        echo $a + $b + $c;
    }

    // -------------------------------------------------------
    // DASHBOARD
    // -------------------------------------------------------
    public function index()
    {
        $user = Auth::user();

        // ── Stats communes ───────────────────────────────────
        $categories = DB::table('categories')->count();

        // ── Stats selon le rôle ──────────────────────────────
        if ($user->role === 'admin') {

            $cars = DB::table('cars')
                ->whereIn('car_status', ['Available', 'Hired', 'Pending'])
                ->count();

            $bookings = DB::table('bookings')->count();
            $users    = DB::table('users')->count();
            $payments = DB::table('payments')->sum('payment_amount');

            // Livraisons
            $liv_pending   = Livraison::where('status', 'pending')->count();
            $liv_en_cours  = Livraison::whereIn('status', ['assigned', 'accepted', 'picked_up'])->count();
            $liv_delivered = Livraison::where('status', 'delivered')->count();
            $liv_total_ca  = Livraison::where('status', 'delivered')->sum('montant_total');

            // Livreurs
            $livreurs_actifs      = Livreur::where('status', 'active')->count();
            $livreurs_disponibles = Livreur::where('status', 'active')->where('is_available', true)->count();

            // Stat livreur personnel : null pour admin
            $livreur_profil = null;

        } elseif ($user->role === 'logistique') {

            $cars = DB::table('cars')
                ->whereIn('car_status', ['Available', 'Hired'])
                ->count();

            $bookings = DB::table('bookings')->count();
            $users    = DB::table('users')->count();
            $payments = 0;

            // Livraisons (vue globale pour logistique)
            $liv_pending   = Livraison::where('status', 'pending')->count();
            $liv_en_cours  = Livraison::whereIn('status', ['assigned', 'accepted', 'picked_up'])->count();
            $liv_delivered = Livraison::where('status', 'delivered')->count();
            $liv_total_ca  = Livraison::where('status', 'delivered')->sum('montant_total');

            $livreurs_actifs      = Livreur::where('status', 'active')->count();
            $livreurs_disponibles = Livreur::where('status', 'active')->where('is_available', true)->count();

            $livreur_profil = null;

        } else {

            // ── Client ou livreur ─────────────────────────────
            $cars = DB::table('cars')
                ->whereIn('car_status', ['Available', 'Hired'])
                ->count();

            $bookings = DB::table('bookings')
                ->where('booking_user', $user->id)
                ->count();

            $users = DB::table('users')->count();

            $payments = DB::table('payments')
                ->join('bookings', 'payments.payment_booking', '=', 'bookings.id')
                ->where('bookings.booking_user', $user->id)
                ->sum('payments.payment_amount');

            // Livraisons du client
            $liv_pending   = Livraison::where('client_id', $user->id)->where('status', 'pending')->count();
            $liv_en_cours  = Livraison::where('client_id', $user->id)->whereIn('status', ['assigned', 'accepted', 'picked_up'])->count();
            $liv_delivered = Livraison::where('client_id', $user->id)->where('status', 'delivered')->count();
            $liv_total_ca  = Livraison::where('client_id', $user->id)->where('status', 'delivered')->sum('montant_total');

            $livreurs_actifs      = 0;
            $livreurs_disponibles = 0;

            // Profil livreur si l'utilisateur est aussi livreur
            $livreur_profil = Livreur::where('user_id', $user->id)->first();
        }

        // ── Alerte profil incomplet ───────────────────────────
        $err = null;
        if (!$user->identifier || !$user->firstname || !$user->lastname || !$user->phone_number || !$user->city) {
            $err = 'Veuillez mettre à jour votre profil afin de profiter pleinement des fonctionnalités de cette plateforme.';
        }

        return view('pages.dashboard', compact(
            'categories',
            'cars',
            'bookings',
            'users',
            'payments',
            'liv_pending',
            'liv_en_cours',
            'liv_delivered',
            'liv_total_ca',
            'livreurs_actifs',
            'livreurs_disponibles',
            'livreur_profil',
            'err'
        ));
    }
}
