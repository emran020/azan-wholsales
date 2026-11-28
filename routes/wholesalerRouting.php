<?php

declare(strict_types=1);

use App\Http\Controllers\WholesalerRouting\ApiLogController;
use App\Http\Controllers\WholesalerRouting\DedupReviewController;
use App\Http\Controllers\WholesalerRouting\MasterCatalogController;
use App\Http\Controllers\WholesalerRouting\ResellerApiCredentialController;
use App\Http\Controllers\WholesalerRouting\RoutedOrderController;
use App\Http\Controllers\WholesalerRouting\RoutingDashboardController;
use App\Http\Controllers\WholesalerRouting\StockMovementController;
use App\Http\Controllers\WholesalerRouting\WholesalerController;
use Illuminate\Support\Facades\Route;

Route::prefix('routing')->name('routing.')->group(function () {
    Route::get('/dashboard', [RoutingDashboardController::class, 'index'])
        ->middleware('can:routing-health-view')
        ->name('dashboard');

    Route::get('/wholesalers', [WholesalerController::class, 'index'])
        ->middleware('can:wholesaler-list')
        ->name('wholesalers.index');
    Route::post('/wholesalers', [WholesalerController::class, 'store'])
        ->middleware('can:wholesaler-create')
        ->name('wholesalers.store');
    Route::put('/wholesalers/{wholesaler}', [WholesalerController::class, 'update'])
        ->middleware('can:wholesaler-edit')
        ->name('wholesalers.update');
    Route::post('/wholesalers/{wholesaler}/sync', [WholesalerController::class, 'syncNow'])
        ->middleware('can:wholesaler-sync')
        ->name('wholesalers.sync');

    Route::get('/catalog', [MasterCatalogController::class, 'index'])
        ->middleware('can:master-catalog-list')
        ->name('catalog.index');
    Route::post('/catalog/audit-stock', [MasterCatalogController::class, 'auditStock'])
        ->middleware('can:master-catalog-manage')
        ->name('catalog.audit-stock');

    Route::get('/dedup-reviews', [DedupReviewController::class, 'index'])
        ->middleware('can:dedup-review-manage')
        ->name('dedup.index');
    Route::post('/dedup-reviews/{review}/resolve', [DedupReviewController::class, 'resolve'])
        ->middleware('can:dedup-review-manage')
        ->name('dedup.resolve');

    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->middleware('can:master-catalog-list')
        ->name('stock-movements.index');

    Route::get('/orders', [RoutedOrderController::class, 'index'])
        ->middleware('can:routed-order-list')
        ->name('orders.index');
    Route::get('/orders/{order}', [RoutedOrderController::class, 'show'])
        ->middleware('can:routed-order-list')
        ->name('orders.show');
    Route::post('/orders/{order}/retry', [RoutedOrderController::class, 'retry'])
        ->middleware('can:routed-order-manage')
        ->name('orders.retry');

    Route::get('/api-logs', [ApiLogController::class, 'index'])
        ->middleware('can:api-log-list')
        ->name('api-logs.index');

    Route::get('/reseller-api', [ResellerApiCredentialController::class, 'index'])
        ->middleware('can:routed-order-manage')
        ->name('reseller-api.index');
    Route::post('/reseller-api/{reseller}/generate', [ResellerApiCredentialController::class, 'generateCredentials'])
        ->middleware('can:routed-order-manage')
        ->name('reseller-api.generate');
    Route::put('/reseller-api/{reseller}', [ResellerApiCredentialController::class, 'updateSettings'])
        ->middleware('can:routed-order-manage')
        ->name('reseller-api.update');
});
