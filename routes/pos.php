<?php

use App\Http\Controllers\Pos\GetPosController;
use App\Http\Controllers\Pos\GetTotalAmountQuantityController;
use App\Http\Controllers\Pos\PosProductDetailsController;
use App\Http\Controllers\Pos\SearchProductDetailsController;
use App\Http\Controllers\Pos\StorePosController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\SuspendPosController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/pos', 'as' => 'admin.pos.', 'middleware' => ['auth']], function () {

    Route::get('/list', [PosController::class, 'index'])
        ->name('index');
    Route::get('/old-create', [PosController::class, 'create'])
        ->name('old-create');

    Route::get('/create', GetPosController::class)
        ->name('create');
    Route::post('/new-create/new-store', StorePosController::class)
        ->name('new-create.new-store');

    Route::get('/reset', [PosController::class, 'pos_session_destroy'])
        ->name('reset');

    Route::post('/store', [PosController::class, 'store'])
        ->name('store');
    Route::get('/show/{id}', [PosController::class, 'show'])
        ->name('show');
    Route::get('/edit/{id}', [PosController::class, 'edit'])
        ->name('edit');
    Route::put('/update/{id}', [PosController::class, 'update'])
        ->name('update');
    Route::delete('/delete/{id}', [PosController::class, 'destroy'])
        ->name('delete');

    Route::get('/suspend-store/', [SuspendPosController::class, 'store'])
        ->name('suspend_store');
    Route::get('/suspend-show/', [SuspendPosController::class, 'show'])
        ->name('suspend_show');
    Route::get('/suspend-edit/{id}', [SuspendPosController::class, 'edit'])
        ->name('suspend_edit');

	Route::get('/suspend-listed/{id}', [SuspendPosController::class, 'suspend_item_listed'])
        ->name('suspend_item_list');

    Route::get('/search-product-details', SearchProductDetailsController::class)
        ->name('search_product_details');

    Route::get('/product-details/{id}', PosProductDetailsController::class)
        ->name('product_details');

    Route::get('/pos/product-delete', [PosController::class, 'product_delete'])
        ->name('product_delete');

    Route::get('/get-total-amount-quantity', GetTotalAmountQuantityController::class)
        ->name('get_total_amount_quantity');

    Route::get('/get-cart-products', [PosController::class, 'getCartProducts'])
        ->name('get_cart_products');

    Route::get('/session-destroy', [PosController::class, 'pos_session_destroy'])
        ->name('session_destroy');

    Route::get('/clear-customer', [PosController::class, 'clearCustomer'])
        ->name('clear_customer');

    Route::get('/get-products', [PosController::class, 'getPosProduct'])
        ->name('get_products');
    Route::get('/get-products-old', [PosController::class, 'getPosProductOld'])
        ->name('get_products_old');
    Route::get('/get-customer-details-old/{id}', [PosController::class, 'getCustomerDetailsOld'])
        ->name('get_customer_details_old');

    Route::get('/warehouse/{id}', [PosController::class, 'getDataByWarehouse'])
        ->name('by_warehouse');

    Route::get('/get-brands', [PosController::class, 'getBrands'])
        ->name('get_brands');

    Route::get('/get-categories', [PosController::class, 'getCategories'])
        ->name('get_categories');

    Route::get('/print-invoice/{id}', [PosController::class, 'printInvoice'])
        ->name('printReciept');

    Route::get('/check-coupon', [PosController::class, 'checkCoupon'])
        ->name('check_coupon');

    Route::get('/get-shipping-charge', [PosController::class, 'getShippingCharge'])
        ->name('get_shipping_charge');
});
