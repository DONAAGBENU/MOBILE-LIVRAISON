<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MealController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\MarketShoppingController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\RevenueController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\OtherServiceController;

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

/* ==================== ROUTES PUBLIQUES ==================== */

Route::post('/clients', [ClientController::class, 'store']);
Route::get('/clients', [ClientController::class, 'index']);


// Authentification
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// Routes publiques accessibles sans authentification
Route::get('/meals', [MealController::class, 'index']);
Route::get('/meals/{meal}', [MealController::class, 'show']);
Route::get('/menus', [MenuController::class, 'index']);

/* ==================== ROUTES PROTÉGÉES ==================== */
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Authentification
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Ressources complètes
    Route::apiResource('meals', MealController::class)->except(['index', 'show']);
    Route::apiResource('clients', ClientController::class);
    Route::apiResource('orders', OrderController::class);
    Route::apiResource('deliveries', DeliveryController::class);
    Route::apiResource('inventory', InventoryController::class);
    Route::apiResource('menus', MenuController::class)->except(['index']);
    Route::apiResource('market-shopping', MarketShoppingController::class);
    Route::apiResource('notifications', NotificationController::class);
    Route::apiResource('revenues', RevenueController::class);
    Route::apiResource('reports', ReportController::class);
    Route::apiResource('other-services', OtherServiceController::class);

    // Routes custom supplémentaires
    Route::prefix('orders')->group(function () {
        Route::post('/{order}/cancel', [OrderController::class, 'cancel']);
        Route::post('/{order}/complete', [OrderController::class, 'complete']);
    });

    Route::prefix('deliveries')->group(function () {
        Route::get('/today', [DeliveryController::class, 'todayDeliveries']);
        Route::post('/{delivery}/status', [DeliveryController::class, 'updateStatus']);
    });

    // Routes pour les statistiques
    Route::prefix('stats')->group(function () {
        Route::get('/revenue', [RevenueController::class, 'dailyRevenue']);
        Route::get('/popular-meals', [MealController::class, 'mostPopular']);
    });
});