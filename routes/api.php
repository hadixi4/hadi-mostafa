<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyImageController;
use App\Http\Controllers\RentalRequestController;
use Illuminate\Support\Facades\Route;

// روابط مفتوحة للكل
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::apiResource('properties', PropertyController::class)->only(['index', 'show']);

// روابط بدها تسجيل دخول
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::apiResource('properties', PropertyController::class)->only(['store', 'update', 'destroy']);

    Route::get('rental-requests', [RentalRequestController::class, 'index']);
    Route::post('properties/{property}/rental-requests', [RentalRequestController::class, 'store']);
    Route::patch('rental-requests/{rentalRequest}', [RentalRequestController::class, 'update']);

    Route::post('properties/{property}/images', [PropertyImageController::class, 'store']);
    Route::delete('images/{image}', [PropertyImageController::class, 'destroy']);
});
