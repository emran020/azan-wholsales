<?php

use App\Http\Controllers\ReturnController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::resource('returns', ReturnController::class);
    Route::get('return-order', [ReturnController::class, 'search_order_for_return'])
        ->name('product.return_order');

    Route::get('return-product', [ReturnController::class, 'return_product'])
        ->name('product.return');

    Route::post('store-return-product', [ReturnController::class, 'store_return_product'])
        ->name('product.return.store');

    Route::get('return-products-modal/{id}', [ReturnController::class, 'return_products_modal'])
        ->name('return.modal');

    Route::get('return-order-details', [ReturnController::class, 'return_order_details'])
        ->name('product.return_order_details');

    Route::get('return-total-amount', [ReturnController::class, 'returnTotalAmount'])
        ->name('product.total_return');

    Route::get('return-total-amount-update', [ReturnController::class, 'return_order_details_updated'])
        ->name('product.total_return_update');

    Route::get('total_return_update_add_is_checked', [ReturnController::class, 'total_return_update_add_is_checked'])
        ->name('product.total_return_update_add_is_checked');

    Route::get('return-total-amount-delete', [ReturnController::class, 'return_order_details_deleted'])
        ->name('product.total_return_delete');

    Route::get('/product-return-session-destroy', [ReturnController::class, 'product_return_session_destroy'])
        ->name('product_return_session_destroy');

    Route::get('get-return-order-item', [ReturnController::class, 'search_order_item_details'])
        ->name('search_order_item_details');

    Route::get('/return-cart-product-delete', [ReturnController::class, 'return_cart_product_delete'])
        ->name('return_cart_product_delete');

    Route::get('/return-get-total-amount-quantity', [ReturnController::class, 'return_get_total_amount_quantity'])
        ->name('return_get_total_amount_quantity');

    Route::get('/single-product-return-session-destroy', [ReturnController::class, 'single_product_return_session_destroy'])
        ->name('single_product_return_session_destroy');

    Route::get('/return/warehouse/{id}', [ReturnController::class, 'getDataByWarehouse'])
        ->name('return.by_warehouse');
});
