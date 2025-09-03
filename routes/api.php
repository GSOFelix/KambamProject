<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::apiResource('user', UserController::class)->middleware('auth.token');

/*Route::middleware('auth.token')->group(function () {
    Route::post('/boards', [BoardController::class, 'store']);
    Route::patch('/boards/{id}', [BoardController::class, 'update']);
    Route::delete('/boards/{id}', [BoardController::class, 'destroy']);
});*/