<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/profile', [AuthController::class, 'profile'])->middleware('auth:sanctum');

Route::post('/profile/image', [AuthController::class, 'updateProfileImage'])->middleware('auth:sanctum');

Route::post('/update_profile', [AuthController::class, 'updateProfile'])->middleware('auth:sanctum');