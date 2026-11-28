<?php

use App\Http\Controllers\Review\ReviewController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/reviews', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::get('list', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('create', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('store', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('edit/{id}', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('update/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::get('status-change/{id}', [ReviewController::class, 'statusChange'])->name('reviews.status-change');
    Route::delete('delete/{id}', [ReviewController::class, 'destroy'])->name('reviews.delete');
    Route::get('product-search', [ReviewController::class, 'productSearch'])->name('reviews.product-search');
    Route::get('customer-search', [ReviewController::class, 'customerSearch'])->name('reviews.customer-search');
});



//./vendor/bin/sail php artisan migrate --path=/database/migrations/2025_07_26_115702_create_reviews_table.php
//./vendor/bin/sail php artisan migrate:refresh  --path=/database/migrations/2025_07_26_115702_create_reviews_table.php
//./vendor/bin/sail php artisan migrate:rollback  --path=/database/migrations/2025_07_26_115702_create_reviews_table.php
