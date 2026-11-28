<?php

use App\Http\Controllers\MedicinePurchase\MedicinePurchaseController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'admin/medicine-purchase',
    'as' => 'admin.medicine-purchase.',
    'middleware' => ['auth'],
    'controller' => MedicinePurchaseController::class,
], function () {
    Route::get('/', 'index')->name('index');
    Route::get('create', 'create')->name('create');
    Route::get('{purchase}', 'show')->whereNumber('purchase')->name('show');
    Route::get('{purchase}/pdf', 'pdf')->whereNumber('purchase')->name('pdf');
    Route::get('{purchase}/print', 'printChallan')->whereNumber('purchase')->name('print');
    Route::get('{purchase}/edit', 'edit')->whereNumber('purchase')->name('edit');
    Route::post('/', 'store')->name('store');
    Route::put('{purchase}', 'update')->whereNumber('purchase')->name('update');
    Route::get('medicines/search', 'searchMedicines')->name('medicines.search');
    Route::put('draft', 'saveDraft')->name('draft.save');
    Route::delete('draft', 'clearDraft')->name('draft.clear');
});
