<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CarController;
use App\Http\Controllers\Api\V1\AffichageController;
use App\Http\Controllers\Api\V1\AlerteController;
use App\Http\Controllers\Api\V1\BookingController;
use App\Http\Controllers\Api\V1\FeedbackController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\DriverController;
use App\Http\Controllers\WhatsAppWebhookController;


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

//Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//    return $request->user();
//});


// LES ROUTES PUBLIQUES
Route::post('/auth/register',[AuthController::class, 'register']);
Route::post('/auth/login',[AuthController::class, 'login']);
Route::post('/auth/reset-pin',[AuthController::class, 'reset_pin']);
Route::post('/auth/reset-password',[AuthController::class, 'reset_password']);

// LES ROUTES EN COURS DE TEST


// Les controles
Route::get('/index', [AffichageController::class, 'index']);

Route::get('/about', [AffichageController::class, 'about']);
Route::get('/cars', [AffichageController::class, 'cars']);
Route::get('/category', [AffichageController::class, 'view_category']);
Route::get('/politique-de-confidentialite', [AffichageController::class, 'policy']);
Route::get('/contact', [AffichageController::class, 'contact']);
//Route::post('/contact', [AffichageController::class, 'contact']);
Route::post('/view_car', [AffichageController::class, 'view_car']);
Route::get('/otrade-alerte', [AffichageController::class, 'alerte']);
Route::get('/list-conducteurs', [AffichageController::class, 'list_conducteur']);
Route::get('/tarifs', [AffichageController::class, 'tarif']);


// LES ROUTES POUR L'aLERTE
Route::post('/add-alertes', [AlerteController::class, 'add']);
Route::get('/confirm-alertes', [AlerteController::class, 'confirm']);
Route::get('/stop-alertes', [AlerteController::class, 'stop']);
//Route::get('/add-alertes', [AffichageController::class, 'alerte']);





// LES ROUTES PROTEGEES
//Route::group(['middleware' => ['auth:sanctum']], function() {

    // LES ROUTERS DE CARS
    Route::get('/list-cars', [CarController::class, 'list']);
	Route::get('/form-cars', [CarController::class, 'form']);
	Route::get('/edit-cars', [CarController::class, 'edit']);
	Route::get('/see-cars', [CarController::class, 'see']);
	Route::post('/add-cars', [CarController::class, 'add']);
	Route::post('/update-cars', [CarController::class, 'update']);

    // Les routes de booking
	Route::post('/list-bookings', [BookingController::class, 'list']);
	Route::post('/add-bookings', [BookingController::class, 'add'])->name('bookings.add');
	Route::get('/see-bookings', [BookingController::class, 'see'])->name('bookings.see');
	Route::get('/pay-bookings', [BookingController::class, 'pay'])->name('bookings.pay');

	Route::get('/confirm-bookings', [BookingController::class, 'confirm']);

	Route::post('/list-payments', [PaymentController::class, 'list'])->name('payments.list');
	Route::post('/add-payments', [PaymentController::class, 'add'])->name('payments.add');

	Route::get('/list-feedbacks', [FeedbackController::class, 'list'])->name('feedbacks.list');
	Route::get('/form-feedbacks', [FeedbackController::class, 'form'])->name('feedbacks.form');
	Route::get('/see-feedbacks', [FeedbackController::class, 'see'])->name('feedbacks.see');
	Route::post('/add-feedbacks', [FeedbackController::class, 'add'])->name('feedbacks.add');
	Route::post('/update-feedbacks', [FeedbackController::class, 'update'])->name('feedbacks.update');

	// CATEGORYCONTROLLER
	//Route::get('/list-cars-by-category', [CategoryController::class, 'list']);
	Route::post('/list-cars-by-category', [AffichageController::class, 'lista']);

	// ROUTE POUR AJOUTER UN CONDUCTEUR
	Route::post('/add-drivers', [DriverController::class, 'add'])->name('drivers.add');


    // LES ROUTES USER ET LOGOUT

    Route::get('/auth/profile',[AuthController::class, 'profile']);
    Route::put('/auth/edit-profile',[AuthController::class, 'edit_profile']);
    Route::put('/auth/update-password',[AuthController::class, 'update_password']);
    Route::post('/auth/logout',[AuthController::class, 'logout']);
    Route::post('/auth/reset-password',[AuthController::class, 'send']);

//});




