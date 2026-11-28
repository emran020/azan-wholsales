<?php

use App\Http\Controllers\ActivityLog\ActivityLogCleanController;
use App\Http\Controllers\ActivityLog\ActivityLogIndexController;
use App\Http\Controllers\ActivityLog\ActivityLogShowController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix'     => 'admin/activity-logs',
    'as'         => 'admin.activity-logs.',
    'middleware' => ['auth'],
], function () {
    Route::get('/', ActivityLogIndexController::class)->name('index');
    Route::delete('/clean', ActivityLogCleanController::class)->name('clean');
    Route::get('/{id}', ActivityLogShowController::class)->whereNumber('id')->name('show');
});
