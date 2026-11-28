<?php

use App\Http\Controllers\Purchase\AddPurchaseCacheRemove;
use App\Http\Controllers\Purchase\PurchaseCreateController;
use App\Http\Controllers\Purchase\PurchaseDeleteController;
use App\Http\Controllers\Purchase\PurchaseEditController;
use App\Http\Controllers\Purchase\PurchaseReturnController;
use App\Http\Controllers\Purchase\PurchaseStoreController;
use App\Http\Controllers\Purchase\PurchaseUpdateController;
use App\Http\Controllers\Purchase\StorePurchaseReturnController;
use App\Http\Controllers\Purchase\PurchaseReturnEnableController;
use App\Http\Controllers\Purchase\UpdatePurchaseCacheRemove;
use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::get('/purchase/add-cache-remove', AddPurchaseCacheRemove::class)
        ->name('purchase.add-cache-remove');
    Route::get('/purchase/update-cache-remove/{id}', UpdatePurchaseCacheRemove::class)
        ->name('purchase.update-cache-remove');

    Route::resource('purchase', PurchaseController::class);
    Route::post('purchase-payment', [PurchaseController::class, 'purchase_payment'])
    ->name('purchase.payment');
    Route::get('purchase-modal/{id}', [PurchaseController::class, 'purchase_modal'])
    ->name('purchase.modal');
    Route::get('payment-histroy/{id}', [PurchaseController::class, 'paymnent_histroy'])
    ->name('payment.histroy');
    Route::get('get-payment-histroy/{id}', [PurchaseController::class, 'get_paymnent_histroy'])
    ->name('purchase.get');
    Route::get('purchase-generate-pdf/{id}', [PurchaseController::class, 'generatePDF'])
    ->name('purchase.generatePDF');
    Route::get('purchase-details/{id}', [PurchaseController::class, 'details'])
    ->name('purchase.details');
    Route::get('/purchase-product-details', [PurchaseController::class, 'purchase_product_details'])
    ->name('purchase_product_details');
    Route::get('/edit-purchase-product-details', [PurchaseController::class, 'edit_purchase_product_details'])
    ->name('edit_purchase_product_details');

    Route::get('/get-total-amount-quantity', [PurchaseController::class, 'get_total_amount_quantity'])
        ->name('get_total_amount_quantity');
    Route::get('/edit-get-total-amount-quantity', [PurchaseController::class, 'edit_get_total_amount_quantity'])
        ->name('edit_get_total_amount_quantity');

    Route::get('/update-purchase-cart-item', [PurchaseController::class, 'updatePurchaseCartItem'])
        ->name('update_purchase_cart_item');
    Route::get('/edit-update-purchase-cart-item', [PurchaseController::class, 'editUpdatePurchaseCartItem'])
        ->name('edit_update_purchase_cart_item');

    Route::get('/purchase-cart-product-delete', [PurchaseController::class, 'purchase_cart_product_delete'])
    ->name('purchase_cart_product_delete');
    Route::get('/edit-purchase-cart-product-delete', [PurchaseController::class, 'edit_purchase_cart_product_delete'])
    ->name('edit_purchase_cart_product_delete');

    Route::get('/purchase-session-destroy', [PurchaseController::class, 'purchase_session_destroy'])
        ->name('purchase_session_destroy');
    Route::get('/update-purchase-session-destroy', [PurchaseController::class, 'update_purchase_session_destroy'])
        ->name('update_purchase_session_destroy');

    Route::get('add-purchase-by-quotation/{id}', [PurchaseController::class, 'add_purchase_by_quotation'])
    ->name('add_purchase_by_quotation');

    Route::get('/purchase/warehouse/{id}', [PurchaseController::class, 'getDataByWarehouse'])
    ->name('purchase.by_warehouse');

	Route::get('print-purchase/{id}', [PurchaseController::class, 'printPurchase'])
        ->name('purchase.printInvoice');



    Route::get('purchase/{purchase}/edit-payments', [PurchaseController::class, 'editPayments'])
    ->name('purchase.edit_payments');

    Route::post('purchase/update-payments', [PurchaseController::class, 'updatePayments'])
     ->name('purchase.update_payments');

    Route::get('/purchase/create', PurchaseCreateController::class)->name('purchase.create');
    Route::post('/purchase', PurchaseStoreController::class)->name('purchase.store');
    Route::get('/purchase/{purchase}/edit', PurchaseEditController::class)->name('purchase.edit');
    Route::put('/purchase/{purchase}', PurchaseUpdateController::class)
        ->name('purchase.update');
    Route::delete('/purchase/{purchase}', PurchaseDeleteController::class)
        ->name('purchase.destroy');

    Route::get('/purchase/return/invoice', PurchaseReturnController::class)->name('purchase.return.invoice');
    Route::post('/purchase/return/invoice', StorePurchaseReturnController::class)->name('purchase.return.invoice');

    Route::put('/{purchase}/return-enable', PurchaseReturnEnableController::class)
        ->name('purchase.return.enable');
});
