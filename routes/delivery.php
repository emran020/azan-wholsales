<?php

use App\Http\Controllers\DeliveryManController;
use App\Http\Controllers\ProductDeliveryController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('delivery', ProductDeliveryController::class);
    Route::get('delivery-order', [ProductDeliveryController::class, 'search_delivery'])
    ->name('delivery.order');
    Route::get('delivery-details', [ProductDeliveryController::class, 'details'])
    ->name('delivery.details');
    Route::post('status/{id}', [ProductDeliveryController::class, 'status'])
    ->name('delivery.status');
    Route::get('generate-pdf/{id}', [ProductDeliveryController::class, 'generatePDF'])
    ->name('delivery.generatePDF');

    Route::resource('delivery_man', DeliveryManController::class);
    Route::get('profile', [DeliveryManController::class, 'profile'])
    ->name('delivery-man.profile');
    Route::post('deliveryman/{id}', [DeliveryManController::class, 'deliverymanStatus'])
    ->name('deliveryman.status');
});
