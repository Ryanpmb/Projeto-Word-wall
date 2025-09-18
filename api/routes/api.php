<?php

use App\Http\Controllers\API\LoginController;
use App\Http\Controllers\API\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('/v1')->name('api.v1.')->group(function() {

    Route::prefix('users')->name('users.')->group(function() {
        Route::post('/', [UserController::class, 'store']);
    });

    Route::post('/login', [LoginController::class, 'store']);
});
Route::get('/', function () {
    return 'opa';
});