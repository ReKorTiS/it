<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ApplicationController;

Route::post('signup', [AuthController::class, 'signup']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('applications', [ApplicationController::class, 'store'])
         ->middleware('role:client');

    Route::get('applications', [ApplicationController::class, 'index']);

    Route::get('applications/{application}', [ApplicationController::class, 'show'])
         ->middleware('can:view,application');

    Route::delete('applications/{application}', [ApplicationController::class, 'destroy'])
         ->middleware('can:delete,application');


    Route::put('applications/{application}', [ApplicationController::class, 'update'])
         ->middleware('role:operator');

    Route::apiResource('categories', CategoryController::class)
         ->middleware('role:operator');
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('logout', [AuthController::class, 'logout']);
});
