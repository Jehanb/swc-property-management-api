<?php

use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\ServiceTypeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\PropertyInquiryController;
use App\Http\Controllers\Api\Admin\ServiceTypeController as AdminServiceTypeController;
use App\Http\Controllers\Api\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Api\ServiceRequestController;
use App\Http\Controllers\Api\Admin\PropertyController as AdminPropertyController;
use App\Http\Controllers\Api\Admin\PropertyImageController as AdminPropertyImageController;
use App\Http\Controllers\Api\Admin\PropertyFeatureController as AdminPropertyFeatureController;
use App\Http\Controllers\Api\Admin\PropertyAmenityController as AdminPropertyAmenityController;
use App\Http\Controllers\Api\Admin\PropertyNearbyPlaceController as AdminPropertyNearbyPlaceController;
use App\Http\Controllers\Api\Admin\PropertyDetailController as AdminPropertyDetailController;

//Public Routes
//Route::post('/register', [AuthController::class, 'register']);

Route::get('/service-types', [ServiceTypeController::class, 'index']);
Route::get('/service-types/{serviceType:slug}', [ServiceTypeController::class, 'show']);
//Route::get('/services/{service:slug}', [ServiceController::class, 'show']);

Route::post('/service-requests', [ServiceRequestController::class, 'store']);

Route::get('properties/', [PropertyController::class, 'index']);
Route::get('properties/{property:slug}', [PropertyController::class, 'show']);


Route::post('/property-inquiries', [PropertyInquiryController::class, 'store']);

//Protected Routes
Route::prefix('admin')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);

    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::get('/user', [AuthController::class, 'user']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::put('/change-password', [AuthController::class, 'changePassword']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/dashboard', function () {
            return ['message' => 'Admin area'];
        });

        Route::prefix('service-types')->group(function () {
            Route::get('/', [AdminServiceTypeController::class, 'index']);
            Route::post('/', [AdminServiceTypeController::class, 'store']);
            Route::get('/{serviceType}', [AdminServiceTypeController::class, 'show']);
            Route::put('/{serviceType}', [AdminServiceTypeController::class, 'update']);
            Route::delete('/{serviceType}', [AdminServiceTypeController::class, 'destroy']);
        });

        Route::prefix('services')->group(function () {
            Route::get('/', [AdminServiceController::class, 'index']);
            Route::post('/', [AdminServiceController::class, 'store']);
            Route::get('/{service}', [AdminServiceController::class, 'show']);
            Route::put('/{service}', [AdminServiceController::class, 'update']);
            Route::delete('/{service}', [AdminServiceController::class, 'destroy']);
        });

        Route::prefix('properties')->group(function () {
            Route::get('/', [AdminPropertyController::class, 'index']);
            Route::post('/', [AdminPropertyController::class, 'store']);
            Route::get('/{property}', [AdminPropertyController::class, 'show']);
            Route::put('/{property}', [AdminPropertyController::class, 'update']);
            Route::delete('/{property}', [AdminPropertyController::class, 'destroy']);
        });

        Route::prefix('properties/{property}')->group(function () {
            Route::get('/images', [AdminPropertyImageController::class, 'index']);
            Route::post('/images', [AdminPropertyImageController::class, 'store']);
            Route::put('/images/{propertyImage}', [AdminPropertyImageController::class, 'update']);
            Route::delete('/images/{propertyImage}', [AdminPropertyImageController::class, 'destroy']);
        });

        Route::prefix('properties/{property}')->group(function () {
            Route::get('/features', [AdminPropertyFeatureController::class, 'index']);
            Route::post('/features', [AdminPropertyFeatureController::class, 'store']);
            Route::put('/features/{propertyFeature}', [AdminPropertyFeatureController::class, 'update']);
            Route::delete('/features/{propertyFeature}', [AdminPropertyFeatureController::class, 'destroy']);
        });

        Route::prefix('properties/{property}')->group(function () {
            Route::get('/amenities', [AdminPropertyAmenityController::class, 'index']);
            Route::post('/amenities', [AdminPropertyAmenityController::class, 'store']);
            Route::put('/amenities/{propertyAmenity}', [AdminPropertyAmenityController::class, 'update']);
            Route::delete('/amenities/{propertyAmenity}', [AdminPropertyAmenityController::class, 'destroy']);
        });

        Route::prefix('properties/{property}')->group(function () {
            Route::get('/nearby-places', [AdminPropertyNearbyPlaceController::class, 'index']);
            Route::post('/nearby-places', [AdminPropertyNearbyPlaceController::class, 'store']);
            Route::put('/nearby-places/{propertyNearbyPlace}', [AdminPropertyNearbyPlaceController::class, 'update']);
            Route::delete('/nearby-places/{propertyNearbyPlace}', [AdminPropertyNearbyPlaceController::class, 'destroy']);
        });

        Route::prefix('properties/{property}')->group(function () {
            Route::get('/details', [AdminPropertyDetailController::class, 'index']);
            Route::post('/details', [AdminPropertyDetailController::class, 'store']);
            Route::put('/details/{propertyDetail}', [AdminPropertyDetailController::class, 'update']);
            Route::delete('/details/{propertyDetail}', [AdminPropertyDetailController::class, 'destroy']);
        });
    });
});