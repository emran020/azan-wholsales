<?php

use App\Http\Controllers\QuotationController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('quotations', QuotationController::class);

    Route::get('/quotation/modal/view', [QuotationController::class, 'showModal'])
        ->name('quotation.modal.view');

    Route::get('/quotation/search-product-details', [QuotationController::class, 'search_product_details'])
        ->name('quotation.search_product_details');

    Route::get('/quotation-get-total-amount-quantity', [QuotationController::class, 'quotation_get_total_amount_quantity'])
        ->name('quotation_get_total_amount_quantity');

    Route::get('/quotation-product-delete', [QuotationController::class, 'quotation_product_delete'])
        ->name('quotation_product_delete');

    Route::get('/quotation/update-search-product-details', [QuotationController::class, 'update_search_product_details'])
        ->name('quotation.update_search_product_details');

    Route::get('/update-quotation-get-total-amount-quantity', [QuotationController::class, 'update_quotation_get_total_amount_quantity'])
        ->name('update_quotation_get_total_amount_quantity');

    Route::get('/update-quotation-product-delete', [QuotationController::class, 'update_quotation_product_delete'])
        ->name('update_quotation_product_delete');

    Route::get('/quotation-session-destroy', [QuotationController::class, 'quotation_session_destroy'])
        ->name('quotation_session_destroy');

    Route::get('/quotation-generate-pdf/{id}', [QuotationController::class, 'generatePDF'])
        ->name('quotation.generatePDF');
     Route::get('/quotation-generate-excel/{id}', [QuotationController::class, 'generateExcel'])
        ->name('quotation.generateExcel');
    Route::get('/quotations-export-excel', [QuotationController::class, 'exportExcel'])
        ->name('quotation.exportExcel');
    Route::get('/quotations-export-pdf', [QuotationController::class, 'exportPDF'])
        ->name('quotation.exportPDF');
});
