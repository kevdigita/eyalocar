<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ResetPassword;
use App\Http\Controllers\ChangePassword;
use App\Http\Controllers\AffichageController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RequestCarController;
use App\Http\Controllers\RequestDriverController;
use App\Http\Controllers\RRCarController;
use App\Http\Controllers\RRDriverController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\RequestGuideController;
use App\Http\Controllers\RRGuideController;
use App\Http\Controllers\GuideReviewController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\EyalocarController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\LivreurController;
use App\Http\Controllers\LivraisonController;
use App\Http\Controllers\LivraisonSSEController;

// ============================================================
// FIREBASE
// ============================================================
Route::resource('users', 'App\Http\Controllers\Firebase\UserController');
Route::get('/fcm', 'App\Http\Controllers\NotificationController@index');
Route::get('/fcm-send', 'App\Http\Controllers\NotificationController@test');

// ============================================================
// WHATSAPP
// ============================================================
Route::get('/whatsapp/health', function () {
    $service = app(\App\Services\WhatsApp\MessageService::class);
    $health  = $service->checkServiceHealth();
    return view('whatsapp.health', compact('health'));
});

// ============================================================
// PAGES PUBLIQUES
// ============================================================
Route::get('/',      [AffichageController::class, 'index'])->name('indexa');
Route::get('/index', [AffichageController::class, 'index'])->name('indexb');
Route::get('/home',  [AffichageController::class, 'index'])->name('indexc');
Route::get('/conditions-whatsapp', [AffichageController::class, 'termsWhatsApp'])
    ->name('legal.whatsapp-terms');
Route::get('/politique-de-confidentialite', [AffichageController::class, 'policyone'])->name('policyone');
Route::get('/politique-dutilisation',       [AffichageController::class, 'policytwo'])->name('policytwo');
Route::get('/politique-de-cookies',         [AffichageController::class, 'policythree'])->name('policythree');
Route::get('/mentions-legales-et-cgu',      [AffichageController::class, 'policyfour'])->name('policyfour');

Route::get('/politique-confidentialite', [AffichageController::class, 'policy_one']);
Route::get('/politique-utilisation',     [AffichageController::class, 'policy_two']);
Route::get('/politique-cookies',         [AffichageController::class, 'policy_three']);
Route::get('/mentions-legales',          [AffichageController::class, 'policy_four']);

Route::get('/add-alertes', [AffichageController::class, 'alerte']);

// ============================================================
// GUIDES TOURISTIQUES (public)
// ============================================================
Route::get('/guide',        [AffichageController::class, 'guide']);
Route::get('/list-guide',   [AffichageController::class, 'list_guide']);
Route::get('/guide/{id}',   [AffichageController::class, 'guide_profile']);

// ============================================================
// SUPPRESSION DE COMPTE (GUEST)
// ============================================================
Route::get('/request-deletion',  [AccountController::class, 'show'])->middleware('guest');
Route::post('/request-deletion', [AccountController::class, 'send'])->middleware('guest')->name('request.deletion');

// ============================================================
// ALERTES
// ============================================================
Route::post('/add-alertes',    [AlerteController::class, 'add'])->name('alertes.add');
Route::get('/confirm-alertes', [AlerteController::class, 'confirm'])->name('alertes.confirm');
Route::get('/stop-alertes',    [AlerteController::class, 'stop'])->name('alertes.stop');

// ============================================================
// AUTHENTIFICATION
// ============================================================
Route::get('/dashboard', function () { return redirect('/dashboard'); })->middleware('auth');

Route::get('/register',  [RegisterController::class, 'create'])->middleware('guest')->name('register');
Route::post('/register', [RegisterController::class, 'store'])->middleware('guest')->name('register.perform');

Route::get('/login',  [LoginController::class, 'show'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest')->name('login.perform');

Route::get('/reset-password',  [ResetPassword::class, 'show'])->middleware('guest')->name('reset-password');
Route::post('/reset-password', [ResetPassword::class, 'send'])->middleware('guest')->name('reset.perform');

Route::get('/change-password',  [ChangePassword::class, 'show'])->middleware('guest')->name('change-password');
Route::post('/change-password', [ChangePassword::class, 'update'])->middleware('guest')->name('change.perform');

Route::get('/dashboard', [HomeController::class, 'index'])->name('home')->middleware('auth');

// ============================================================
// SUPPORT
// ============================================================
Route::get('/support',  [SupportController::class, 'form']);
Route::post('/support', [SupportController::class, 'send'])->name('support_send');

// ============================================================
// ZONE AUTHENTIFIÉE
// ============================================================
Route::middleware(['auth'])->group(function () {

    // ----------------------------------------------------------
    // ESPACE FRONT (EYALOCAR)
    // ----------------------------------------------------------
    Route::post('/ajouter-conducteur',   [EyalocarController::class, 'ajouter_conducteur'])->name('ajouter_conducteur');

    Route::get('/rechercher-conducteur',  [EyalocarController::class, 'formulaire_rconducteur']);
    Route::post('/rechercher-conducteur', [EyalocarController::class, 'rechercher_conducteur'])->name('rechercher_conducteur');

    Route::get('/ajouter-guide',  [EyalocarController::class, 'formulaire_guide']);
    Route::post('/ajouter-guide', [EyalocarController::class, 'ajouter_guide'])->name('ajouter_guide');

    Route::get('/rechercher-guide',  [EyalocarController::class, 'formulaire_rguide']);
    Route::post('/rechercher-guide', [EyalocarController::class, 'rechercher_guide'])->name('rechercher_guide');

    Route::post('/guide-reviews', [GuideReviewController::class, 'store'])->name('guide-reviews.store');

    Route::get('/ajouter-voiture',  [EyalocarController::class, 'formulaire_voiture']);
    Route::post('/ajouter-voiture', [EyalocarController::class, 'ajouter_voiture'])->name('ajouter_voiture');

    Route::get('/rechercher-voiture',  [EyalocarController::class, 'formulaire_rvoiture']);
    Route::post('/rechercher-voiture', [EyalocarController::class, 'rechercher_voiture'])->name('rechercher_voiture');

    Route::get('/profil',              [EyalocarController::class, 'profil']);
    Route::get('/demande-voitures',    [EyalocarController::class, 'demande_voitures']);
    Route::get('/demande-conducteurs', [EyalocarController::class, 'demande_conducteurs']);
    Route::get('/demande-guides',      [EyalocarController::class, 'demande_guides']);
    Route::get('/demande-voiture',     [EyalocarController::class, 'demande_voiture']);
    Route::get('/demande-conducteur',  [EyalocarController::class, 'demande_conducteur']);
    Route::get('/demande-guide',       [EyalocarController::class, 'demande_guide']);

    Route::get('/formulaire-reservation-voiture',    [EyalocarController::class, 'formulaire_reservation_voiture']);
    Route::get('/formulaire-reservation-conducteur', [EyalocarController::class, 'formulaire_reservation_conducteur']);
    Route::get('/formulaire-reservation-guide',      [EyalocarController::class, 'formulaire_reservation_guide']);

    Route::get('/reserver-voiture',    [EyalocarController::class, 'demande_voiture']);
    Route::get('/reserver-conducteur', [EyalocarController::class, 'demande_conducteur']);
    Route::get('/reserver-guide',      [EyalocarController::class, 'demande_guide']);

    Route::post('/reserver-voiture',    [EyalocarController::class, 'reserver_voiture']);
    Route::post('/reserver-conducteur', [EyalocarController::class, 'reserver_conducteur']);
    Route::post('/reserver-guide',      [EyalocarController::class, 'formulaire_reservation_guide']);

    Route::get('/reservations', [EyalocarController::class, 'reservations']);
    Route::get('/paiements',    [EyalocarController::class, 'paiements']);
    Route::get('/payer',        [EyalocarController::class, 'payer']);

    Route::get('/notifications', [HomeController::class, 'notifications']);

    // ----------------------------------------------------------
    // PROFIL & AUTH
    // ----------------------------------------------------------
    Route::get('/profile',  [UserProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::post('/update-device-token', [UserProfileController::class, 'updateDeviceToken'])->name('profile.updatedevicetoken');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // ----------------------------------------------------------
    // PARAMÈTRES
    // ----------------------------------------------------------
    Route::get('/form-settings',    [SettingController::class, 'show'])->name('form-settings');
    Route::get('/update-settings',  [SettingController::class, 'show']);
    Route::post('/update-settings', [SettingController::class, 'update'])->name('settings.update');

    // ----------------------------------------------------------
    // DEMANDES VÉHICULES & CONDUCTEURS
    // ----------------------------------------------------------
    Route::get('/list-requestcars',    [RequestCarController::class, 'index'])->name('list-requestcars');
    Route::get('/list-requestdrivers', [RequestDriverController::class, 'index'])->name('list-requestdrivers');
    Route::get('/list-requestguides',  [RequestGuideController::class, 'index'])->name('list-requestguides');

    Route::get('/view-requestcars',    [RequestCarController::class, 'view'])->name('view-requestcars');
    Route::get('/view-requestdrivers', [RequestDriverController::class, 'view'])->name('view-requestdrivers');
    Route::get('/view-requestguides',  [RequestGuideController::class, 'view'])->name('view-requestguides');

    Route::post('/add-rrcars',    [RRCarController::class, 'add'])->name('add-rrcars');
    Route::post('/add-rrdrivers', [RRDriverController::class, 'add'])->name('add-rrdrivers');
    Route::post('/add-rrguides',  [RRGuideController::class, 'add'])->name('add-rrguides');

    Route::get('/send-rrcars',    [RRCarController::class, 'send'])->name('send-rrcars');
    Route::get('/sendno-rrcars',  [RRCarController::class, 'sendno'])->name('sendno-rrcars');
    Route::get('/send-rrdrivers', [RRDriverController::class, 'send'])->name('send-rrdrivers');
    Route::get('/sendno-rrdrivers', [RRDriverController::class, 'sendno'])->name('sendno-rrdrivers');
    Route::get('/send-rrguides',  [RRGuideController::class, 'send'])->name('send-rrguides');
    Route::get('/sendno-rrguides', [RRGuideController::class, 'sendno'])->name('sendno-rrguides');

    // ----------------------------------------------------------
    // TARIFS
    // ----------------------------------------------------------
    Route::get('/list-tarifs',    [TarifController::class, 'list'])->name('tarifs.list');
    Route::get('/form-tarifs',    [TarifController::class, 'form'])->name('tarifs.form');
    Route::get('/edit-tarifs',    [TarifController::class, 'edit'])->name('tarifs.edit');
    Route::get('/add-tarifs',     [TarifController::class, 'list']);
    Route::get('/update-tarifs',  [TarifController::class, 'list']);
    Route::post('/add-tarifs',    [TarifController::class, 'add'])->name('tarifs.add');
    Route::post('/update-tarifs', [TarifController::class, 'update'])->name('tarifs.update');
    Route::get('/delete-tarifs',  [TarifController::class, 'delete']);

    // ----------------------------------------------------------
    // CONDUCTEURS
    // ----------------------------------------------------------
    Route::get('/list-drivers',    [DriverController::class, 'list'])->name('drivers.list');
    Route::get('/edit-drivers',    [DriverController::class, 'edit'])->name('drivers.edit');
    Route::get('/update-drivers',  [DriverController::class, 'list']);
    Route::post('/update-drivers', [DriverController::class, 'update'])->name('drivers.update');
    Route::get('/delete-drivers',  [DriverController::class, 'delete']);
    Route::get('/publish-drivers', [DriverController::class, 'publish']);

    // ----------------------------------------------------------
    // GUIDES TOURISTIQUES
    // ----------------------------------------------------------
    Route::get('/list-guides',    [GuideController::class, 'list'])->name('guides.list');
    Route::get('/form-guides',    [GuideController::class, 'form'])->name('guides.form');
    Route::get('/edit-guides',    [GuideController::class, 'edit'])->name('guides.edit');
    Route::get('/update-guides',  [GuideController::class, 'list']);
    Route::post('/add-guides',    [GuideController::class, 'add'])->name('guides.add');
    Route::post('/update-guides', [GuideController::class, 'update'])->name('guides.update');
    Route::get('/delete-guides',  [GuideController::class, 'delete']);
    Route::get('/publish-guides', [GuideController::class, 'publish']);

    // ----------------------------------------------------------
    // VÉHICULES
    // ----------------------------------------------------------
    Route::get('/list-cars',    [CarController::class, 'list'])->name('cars.list');
    Route::get('/form-cars',    [CarController::class, 'form'])->name('cars.form');
    Route::get('/edit-cars',    [CarController::class, 'edit'])->name('cars.edit');
    Route::get('/see-cars',     [CarController::class, 'see'])->name('cars.see');
    Route::get('/add-cars',     [CarController::class, 'list']);
    Route::get('/update-cars',  [CarController::class, 'list']);
    Route::post('/add-cars',    [CarController::class, 'add'])->name('cars.add');
    Route::post('/update-cars', [CarController::class, 'update'])->name('cars.update');
    Route::get('/delete-cars',  [CarController::class, 'delete']);
    Route::get('/approve-cars',    [CarController::class, 'approve'])->name('cars.approve');
    Route::get('/disapprove-cars', [CarController::class, 'disapprove'])->name('cars.disapprove');

    // ----------------------------------------------------------
    // CLIENTS
    // ----------------------------------------------------------
    Route::get('/list-users', [ClientController::class, 'list'])->name('users.list');

    // ----------------------------------------------------------
    // RÉSERVATIONS
    // ----------------------------------------------------------
    Route::get('/list-bookings',   [BookingController::class, 'list'])->name('bookings.list');
    Route::get('/see-bookings',    [BookingController::class, 'see'])->name('bookings.see');
    Route::get('/pay-bookings',    [BookingController::class, 'pay'])->name('bookings.pay');
    Route::get('/approve-bookings',    [BookingController::class, 'approve'])->name('bookings.approve');
    Route::get('/disapprove-bookings', [BookingController::class, 'disapprove'])->name('bookings.disapprove');
    Route::get('/confirm-bookings',    [BookingController::class, 'confirm']);
    Route::get('/remind-payment',      [BookingController::class, 'remind'])->name('payments.remind');
    Route::get('/add-amount',          [BookingController::class, 'list']);
    Route::post('/add-amount',         [BookingController::class, 'addamount'])->name('bookings.addamount');

    // ----------------------------------------------------------
    // PAIEMENTS
    // ----------------------------------------------------------
    Route::get('/list-payments',    [PaymentController::class, 'list'])->name('payments.list');
    Route::get('/verify-payments',  [PaymentController::class, 'verify'])->name('payments.verify');
    Route::get('/reject-payments',  [PaymentController::class, 'reject'])->name('payments.reject');

    // ----------------------------------------------------------
    // FEEDBACKS
    // ----------------------------------------------------------
    Route::get('/list-feedbacks',    [FeedbackController::class, 'list'])->name('feedbacks.list');
    Route::get('/form-feedbacks',    [FeedbackController::class, 'form'])->name('feedbacks.form');
    Route::get('/edit-feedbacks',    [FeedbackController::class, 'edit'])->name('feedbacks.edit');
    Route::get('/see-feedbacks',     [FeedbackController::class, 'see'])->name('feedbacks.see');
    Route::get('/add-feedbacks',     [FeedbackController::class, 'list']);
    Route::get('/publish-feedbacks', [FeedbackController::class, 'publish'])->name('feedbacks.publish');
    Route::post('/add-feedbacks',    [FeedbackController::class, 'add'])->name('feedbacks.add');
    Route::post('/update-feedbacks', [FeedbackController::class, 'update'])->name('feedbacks.update');

    // ----------------------------------------------------------
    // CATÉGORIES
    // ----------------------------------------------------------
    Route::get('/list-cars-by-category',    [CategoryController::class, 'list'])->name('cars.list_by_category2');
    Route::post('/list-cars-by-category',   [CategoryController::class, 'list'])->name('cars.list_by_category');
    Route::post('/update-cars-by-category', [CategoryController::class, 'update'])->name('cars.update_by_category');

    // ==========================================================
    // SSE — Suivi temps réel (Server-Sent Events)
    // Une seule connexion HTTP persistante, pas de polling
    // ==========================================================
    Route::get('/livraisons/{livraison}/stream',        [LivraisonSSEController::class, 'stream'])->name('sse.livraison');
    Route::get('/livreur/stream',                       [LivraisonSSEController::class, 'streamLivreur'])->name('sse.livreur');

    // ==========================================================
    // LIVRAISONS — ESPACE CLIENT (tous les utilisateurs connectés)
    // ==========================================================
    Route::get('/livraisons',                    [LivraisonController::class, 'clientIndex'])->name('client.livraisons.index');
    Route::post('/livraisons',                   [LivraisonController::class, 'clientStore'])->name('client.livraisons.store');
    Route::get('/livraisons/{livraison}/suivi',  [LivraisonController::class, 'clientSuivi'])->name('client.livraisons.suivi');

    // ==========================================================
    // LIVRAISONS — API (polling GPS, calcul prix)
    // ==========================================================
    Route::get('/api/livraisons/calcul-prix',           [LivraisonController::class, 'apiCalculPrix'])->name('api.livraison.calcul');
    Route::get('/api/livraisons/{livraison}/position',  [LivraisonController::class, 'apiPosition'])->name('api.livraison.position');
    Route::post('/api/livraisons/{livraison}/position', [LivraisonController::class, 'livreurUpdatePosition'])->name('api.livreur.position.update');

    // ==========================================================
    // LIVRAISONS — ESPACE LIVREUR
    // ==========================================================
    Route::get('/mes-livraisons',                           [LivraisonController::class, 'livreurIndex'])->name('livreur.livraisons.index');
    Route::post('/mes-livraisons/{livraison}/accepter',     [LivraisonController::class, 'livreurAccepter'])->name('livreur.livraisons.accepter');
    Route::post('/mes-livraisons/{livraison}/recuperer',    [LivraisonController::class, 'livreurRecuperer'])->name('livreur.livraisons.recuperer');
    Route::post('/mes-livraisons/{livraison}/livrer',       [LivraisonController::class, 'livreurLivrer'])->name('livreur.livraisons.livrer');

    // ==========================================================
    // LIVRAISONS — ESPACE ADMIN / LOGISTIQUE
    // ==========================================================
    Route::get('/admin/livraisons',                         [LivraisonController::class, 'adminIndex'])->name('admin.livraisons.index');
    Route::get('/admin/livraisons/{livraison}',             [LivraisonController::class, 'adminShow'])->name('admin.livraisons.show');
    Route::post('/admin/livraisons/{livraison}/assigner',   [LivraisonController::class, 'assigner'])->name('admin.livraisons.assigner');
    Route::post('/admin/livraisons/{livraison}/annuler',    [LivraisonController::class, 'annulerAdmin'])->name('admin.livraisons.annuler');

    // Tarifs livraison (admin uniquement — contrôle dans le contrôleur)
    Route::get('/admin/livraisons-tarifs',  [LivraisonController::class, 'tarifIndex'])->name('admin.livraisons.tarifs');
    Route::post('/admin/livraisons-tarifs', [LivraisonController::class, 'tarifUpdate'])->name('admin.livraisons.tarifs.update');

    // ==========================================================
    // LIVREURS — GESTION ADMIN / LOGISTIQUE
    // ==========================================================
    Route::get('/admin/livreurs',                    [LivreurController::class, 'index'])->name('admin.livreurs.index');
    Route::get('/admin/livreurs/ajouter',            [LivreurController::class, 'create'])->name('admin.livreurs.create');
    Route::post('/admin/livreurs',                   [LivreurController::class, 'store'])->name('admin.livreurs.store');
    Route::get('/admin/livreurs/{livreur}/modifier', [LivreurController::class, 'edit'])->name('admin.livreurs.edit');
    Route::put('/admin/livreurs/{livreur}',          [LivreurController::class, 'update'])->name('admin.livreurs.update');
    Route::delete('/admin/livreurs/{livreur}',       [LivreurController::class, 'destroy'])->name('admin.livreurs.destroy');

});
