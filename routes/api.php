<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TouristDestinationController;
use App\Http\Controllers\Api\AccommodationController;
use App\Http\Controllers\Api\FacilityController;

Route::apiResource('tourist-destinations', TouristDestinationController::class);
Route::apiResource('accommodation', AccommodationController::class);
Route::apiResource('facility', FacilityController::class);
