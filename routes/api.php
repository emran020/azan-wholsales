<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerreviewController;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    // return $request->user();
// });

Route::middleware(['auth:sanctum'])->group(function () {});

Route::post('socialevents/create', [CustomerreviewController::class, 'store']);

// Daraz OAuth Callback fallback if /api/callback is routed to suadmin
Route::get('/callback', [\App\Http\Controllers\Daraz\DarazAdminController::class, 'oauthCallback']);

// =========================================================================
// Multi-Wholesaler Aggregation & Smart Reseller Order Routing REST API (v1)
// =========================================================================
Route::prefix('v1')
    ->middleware([
        \App\Http\Middleware\AuthenticateResellerApi::class,
        'throttle:reseller-api',
        \App\Http\Middleware\LogApiTraffic::class.':reseller_api',
    ])
    ->group(function () {
        Route::get('/products', [\App\Http\Controllers\Api\V1\ProductCatalogController::class, 'index'])
            ->name('api.v1.products.index');
        Route::get('/products/{sku}/stock', [\App\Http\Controllers\Api\V1\ProductCatalogController::class, 'stock'])
            ->name('api.v1.products.stock');
        Route::post('/orders', [\App\Http\Controllers\Api\V1\OrderController::class, 'store'])
            ->name('api.v1.orders.store');
        Route::get('/orders/{id}', [\App\Http\Controllers\Api\V1\OrderController::class, 'show'])
            ->name('api.v1.orders.show');
    });

// Internal Wholesaler Sync & Real-Time Webhook Ingestion
Route::prefix('internal/v1')
    ->middleware([\App\Http\Middleware\LogApiTraffic::class.':wholesaler_webhook'])
    ->group(function () {
        Route::post('/sync/wholesaler/{id}', [\App\Http\Controllers\Api\V1\InternalWholesalerSyncController::class, 'triggerSync'])
            ->middleware(['auth:sanctum'])
            ->name('internal.v1.sync.wholesaler');
        Route::post('/webhooks/wholesaler/{wholesaler_slug}', [\App\Http\Controllers\Api\V1\InternalWholesalerSyncController::class, 'ingestWebhook'])
            ->name('internal.v1.webhooks.wholesaler');
    });
