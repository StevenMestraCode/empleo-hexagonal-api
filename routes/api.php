<?php

use Illuminate\Support\Facades\Route;
use App\EntryPoints\REST\v1\Controllers\AuthController;
use App\EntryPoints\REST\v1\Controllers\EmpleoController; 

Route::prefix('v1')->group(function () {
    
    
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);

   
    Route::middleware('auth:api')->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

       
        Route::get('empleos', [EmpleoController::class, 'index']);
        Route::get('empleos/{id}', [EmpleoController::class, 'show']);

      
        Route::middleware('role:admin')->group(function () {
            Route::post('empleos', [EmpleoController::class, 'store']);
            Route::put('empleos/{id}', [EmpleoController::class, 'update']);
            Route::delete('empleos/{id}', [EmpleoController::class, 'destroy']);
        });
    });
});