<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\CardsController;
use App\Http\Controllers\ColumnsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::post('login', [AuthController::class, 'login']);

Route::get('logout', [AuthController::class, 'logout'])->middleware('auth.token');

Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth.token');


Route::apiResource('user', UserController::class);

//Rotas de Boards
Route::get('/boards', [BoardController::class, 'index']);
Route::get('/boards/{id}', [BoardController::class, 'show']);

Route::middleware('auth.token')->group(function () {
    Route::post('/boards', [BoardController::class, 'store']);
    Route::patch('/boards/{id}', [BoardController::class, 'update']);
    Route::delete('/boards/{id}', [BoardController::class, 'destroy']);
});


//Rotas de Column
Route::middleware('auth.token')->group(function () {
    Route::post('/boards/{id}/columns', [ColumnsController::class, 'store']);
    Route::patch('/columns/{id}', [ColumnsController::class, 'update']);
    Route::delete('/columns/{id}', [ColumnsController::class, 'destroy']);
});

//Rotas de Card

Route::get('/cards/{id}',[CardsController::class, 'show']);

Route::middleware('auth.token')->group(function () {
    Route::post('/boards/{id}/cards', [CardsController::class, 'store']);
    Route::patch('/cards/{id}', [CardsController::class, 'update']);
    Route::delete('/cards/{id}', [CardsController::class, 'destroy']);
});
