<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerreviewController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    // return $request->user();
// });

Route::middleware(['auth:sanctum'])->group(function () {});

Route::post('socialevents/create', [CustomerreviewController::class, 'store']);

// Daraz OAuth Callback fallback if /api/callback is routed to suadmin
Route::get('/callback', [\App\Http\Controllers\Daraz\DarazAdminController::class, 'oauthCallback']);
