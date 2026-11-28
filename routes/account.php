<?php

use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::resource('chart_acounts', ChartOfAccountController::class);
    Route::resource('income', IncomeController::class);
    Route::resource('expense', ExpenseController::class);
    
    Route::get('/income-getData', [IncomeController::class, 'getData'])->name('income.getData');
    Route::get('/income-getDataById', [IncomeController::class, 'getDataById'])->name('income.getDataById');
    Route::get('/income-getIncomeNameById', [IncomeController::class, 'getIncomeNameById'])->name('income.getIncomeNameById');

    Route::get('/expense-getData', [ExpenseController::class, 'getData'])->name('expense.getData');
    Route::get('/expense-getDataById', [ExpenseController::class, 'getDataById'])->name('expense.getDataById');
    Route::get('/expense-getExpenseNameById', [ExpenseController::class, 'getExpenseNameById'])->name('expense.getExpenseNameById');
    
});