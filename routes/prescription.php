<?php

use App\Http\Controllers\Prescription\PrescriptionController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/prescriptions', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::get('list', [PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('show/{id}', [PrescriptionController::class, 'show'])->name('prescriptions.show');
    Route::post('update-status/{id}', [PrescriptionController::class, 'updateStatus'])->name('prescriptions.update-status');
    Route::delete('delete/{id}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
});
