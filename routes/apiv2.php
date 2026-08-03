<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V2\AuthController;
use App\Http\Controllers\Api\V2\AccountController;
use App\Http\Controllers\Api\V2\CategoryController;
use App\Http\Controllers\Api\V2\CarController;
use App\Http\Controllers\Api\V2\AffichageController;
use App\Http\Controllers\Api\V2\AlerteController;
use App\Http\Controllers\Api\V2\BookingController;
use App\Http\Controllers\Api\V2\FeedbackController;
use App\Http\Controllers\Api\V2\PaymentController;
use App\Http\Controllers\Api\V2\DriverController;
use App\Http\Controllers\Api\V2\RequestCarController;
use App\Http\Controllers\Api\V2\RequestDriverController;

use App\Http\Controllers\Api\V2\RRCarController;
use App\Http\Controllers\Api\V2\RRDriverController;
use App\Http\Controllers\Api\V2\SettingController;
use App\Http\Controllers\WhatsAppWebhookController;
use App\Http\Controllers\LivraisonController;
use App\Http\Controllers\LivraisonSSEController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::prefix('webhook')->withoutMiddleware('throttle:api')->group(function () {
    Route::match(['get', 'post'], 'whatsapp', [WhatsAppWebhookController::class, 'handle']);
});
// LES ROUTES PUBLIQUES
Route::post('/auth/register',[AuthController::class, 'register']);
Route::post('/auth/login',[AuthController::class, 'login']);
Route::post('/auth/reset-pin',[AuthController::class, 'reset_pin']);
Route::post('/auth/reset-password',[AuthController::class, 'reset_password']);
Route::post('/request-deletion', [AccountController::class, 'send']);


// LES ROUTES EN COURS DE TEST
Route::post('/cars', [AffichageController::class, 'cars']);
Route::get('/category', [AffichageController::class, 'view_category']);
Route::post('/view-car', [AffichageController::class, 'view_car']);
Route::get('/list-conducteurs', [AffichageController::class, 'list_conducteur']);
Route::get('/tarifs', [AffichageController::class, 'tarif']);
Route::post('/add-alertes', [AlerteController::class, 'add']);

// LES NOUVELLES ROUTES DE LA SOIE
Route::get('/setting', [SettingController::class, 'get']);



/**
 * LES ROUTES
 * register, login, reset-pin, reset-password,
 * cars, category, view-car,list-conducteurs,
 * tarifs, add-alertes
 *
 * n'ont pas besoin d'authentification !!
 */

// LES ROUTES PROTEGEES
Route::group(['middleware' => ['auth:sanctum']], function() {
	// FIREBASE ET LES REQUESTES AVEC NOTIFICATION
	Route::post('/add-requestcars', [RequestCarController::class, 'add']);
	Route::post('/add-requestdrivers', [RequestDriverController::class, 'add']);

	Route::post('/get-requestcars', [RequestCarController::class, 'get']);
	Route::post('/get-requestdrivers', [RequestDriverController::class, 'get']);

	Route::post('/get-rrcars', [RRCarController::class, 'get']);
	Route::post('/get-rrdrivers', [RRDriverController::class, 'get']);

	Route::post('/update-rrcars', [RRCarController::class, 'update']);
	Route::post('/update-rrdrivers', [RRDriverController::class, 'update']);



    // LES ROUTERS DE CARS
    Route::get('/list-cars', [CarController::class, 'list']);
	Route::get('/edit-cars', [CarController::class, 'edit']);
	Route::post('/add-cars', [CarController::class, 'add']);
	Route::post('/update-cars', [CarController::class, 'update']);

	// LES ROUTES ALERTES
	Route::get('/list-alertes', [AlerteController::class, 'list']);
	Route::post('/confirm-alertes', [AlerteController::class, 'confirm']);
	Route::post('/stop-alertes', [AlerteController::class, 'stop']);


    // Les routes de booking
	Route::post('/list-bookings', [BookingController::class, 'list'])->name('bookings.list');
	Route::post('/add-bookings', [BookingController::class, 'add'])->name('bookings.add');
	Route::get('/pay-bookings', [BookingController::class, 'pay'])->name('bookings.pay');
	Route::get('/confirm-bookings', [BookingController::class, 'confirm']);

	Route::post('/list-payments', [PaymentController::class, 'list'])->name('payments.list');
	Route::post('/add-payments', [PaymentController::class, 'add'])->name('payments.add');

	Route::get('/list-feedbacks', [FeedbackController::class, 'list'])->name('feedbacks.list');
	Route::get('/form-feedbacks', [FeedbackController::class, 'form'])->name('feedbacks.form');
	Route::post('/add-feedbacks', [FeedbackController::class, 'add'])->name('feedbacks.add');
	Route::post('/update-feedbacks', [FeedbackController::class, 'update'])->name('feedbacks.update');

	// CATEGORYCONTROLLER
	Route::post('/list-cars-by-category', [AffichageController::class, 'lista']);

	// ROUTE POUR AJOUTER UN CONDUCTEUR
	Route::post('/add-drivers', [DriverController::class, 'add'])->name('drivers.add');

    // LES ROUTES USER ET DECONNEXION
    Route::post('/auth/profile',[AuthController::class, 'profile']);
    Route::post('/auth/edit-profile',[AuthController::class, 'edit_profile']);
    Route::post('/auth/update-password',[AuthController::class, 'update_password']);
    Route::post('/auth/logout',[AuthController::class, 'logout']);


       Route::get('/livraisons', [LivraisonController::class, 'apiClientIndex'])
        ->name('api.client.livraisons.index');

    Route::post('/livraisons', [LivraisonController::class, 'clientStore'])
        ->name('api.client.livraisons.store');

    // 3. Détail d'une livraison (avec position livreur + statut)
    //    GET  /api/livraisons/{id}/position
    Route::get('/livraisons/{livraison}/position', [LivraisonController::class, 'apiPosition'])
        ->name('api.livraisons.position');
    // ✅ Note: apiPosition() existe déjà dans votre contrôleur

    // ── LIVREUR ───────────────────────────────────────────────────

    // 4. Envoyer sa position GPS (livreur → serveur)
    //    POST /api/livraisons/{id}/position
    Route::post('/livraisons/{livraison}/position', [LivraisonController::class, 'livreurUpdatePosition'])
        ->name('api.livreur.position.update');
});




