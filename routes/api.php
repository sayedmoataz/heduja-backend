<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\AppConfigController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/profile', [AuthController::class, 'profile'])->middleware('auth:sanctum');

Route::post('/profile/image', [AuthController::class, 'updateProfileImage'])->middleware('auth:sanctum');

Route::post('/update_profile', [AuthController::class, 'updateProfile'])->middleware('auth:sanctum');

Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
Route::post('/check-otp', [AuthController::class, 'checkOtp']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::get('/app-configs', [AppConfigController::class, 'index']);
Route::get('/categories', [CategoryController::class, 'index']);
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GovernorateController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\BannerController;

Route::post('/contact-us', [ContactMessageController::class, 'store']);
Route::get('/faqs', [FaqController::class, 'index']);
Route::get('/governorates', [GovernorateController::class, 'index']);
Route::get('/governorates/{id}/cities', [CityController::class, 'getByGovernorate']);
Route::get('/banners', [BannerController::class, 'index']);
