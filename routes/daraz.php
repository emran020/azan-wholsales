<?php

declare(strict_types=1);

use App\Http\Controllers\Daraz\DarazAdminController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/daraz', 'as' => 'admin.daraz.', 'middleware' => ['auth']], function (): void {

    // Settings & Credentials
    Route::get('/', [DarazAdminController::class, 'settings'])
        ->middleware('can:daraz-view')->name('settings');
    Route::post('/settings', [DarazAdminController::class, 'updateSettings'])
        ->middleware('can:daraz-manage')->name('settings.update');
    Route::post('/test-connection', [DarazAdminController::class, 'testConnection'])
        ->middleware('can:daraz-manage')->name('test-connection');
    Route::get('/oauth/authorize', [DarazAdminController::class, 'oauthRedirect'])
        ->middleware('can:daraz-manage')->name('oauth.authorize');
    Route::get('/oauth/callback', [DarazAdminController::class, 'oauthCallback'])
        ->middleware('can:daraz-manage')->name('oauth.callback');
    Route::post('/refresh-token', [DarazAdminController::class, 'refreshAccessToken'])
        ->middleware('can:daraz-manage')->name('refresh-token');
    Route::post('/recalculate-prices', [DarazAdminController::class, 'recalculateAllPrices'])
        ->middleware('can:daraz-manage')->name('recalculate-prices');

    // Category Mappings
    Route::get('/categories', [DarazAdminController::class, 'categories'])
        ->middleware('can:daraz-view')->name('categories');
    Route::get('/categories/daraz-tree', [DarazAdminController::class, 'fetchDarazCategories'])
        ->middleware('can:daraz-view')->name('categories.daraz-tree');
    Route::post('/categories', [DarazAdminController::class, 'storeCategoryMapping'])
        ->middleware('can:daraz-manage')->name('categories.store');
    Route::delete('/categories/{id}', [DarazAdminController::class, 'deleteCategoryMapping'])
        ->middleware('can:daraz-manage')->name('categories.delete');

    // Products Import & Sync
    Route::get('/products', [DarazAdminController::class, 'products'])
        ->middleware('can:daraz-view')->name('products');
    Route::get('/products/{productId}/details', [DarazAdminController::class, 'productDetails'])
        ->middleware('can:daraz-view')->name('products.details');
    Route::post('/products/import', [DarazAdminController::class, 'importEligibleProducts'])
        ->middleware('can:daraz-manage')->name('products.import');
    Route::post('/products/{productId}/sync', [DarazAdminController::class, 'syncSingleProduct'])
        ->middleware('can:daraz-manage')->name('products.sync');

    // Orders Sync
    Route::get('/orders', [DarazAdminController::class, 'orders'])
        ->middleware('can:daraz-view')->name('orders');
    Route::post('/orders/pull', [DarazAdminController::class, 'pullOrdersNow'])
        ->middleware('can:daraz-manage')->name('orders.pull');
    Route::post('/orders/{id}/retry', [DarazAdminController::class, 'retryOrder'])
        ->middleware('can:daraz-manage')->name('orders.retry');

    // Sync Audit Logs
    Route::get('/logs', [DarazAdminController::class, 'logs'])
        ->middleware('can:daraz-view')->name('logs');
});
