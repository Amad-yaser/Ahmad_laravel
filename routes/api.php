<?php

use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('register',[UserController::class,'register']);
Route::post('login',[UserController::class,'login']);
Route::middleware(['auth:sanctum', 'CheckUser'])->get('users/all', [UserController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout',[UserController::class,'logout']);
    Route::put('/users/{id}', [UserController::class,'update']);
    Route::delete('/users/{id}', [UserController::class,'destroy']);
});