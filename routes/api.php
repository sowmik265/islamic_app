<?php

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\PrayerTimeController;

Route::prefix('v1')->group(function () {

    // Location & Date API
    Route::get('/location-info', [LocationController::class, 'getLocationInfo']);

    // Prayer Times (includes prohibited times)
    Route::get('/prayer-times', [PrayerTimeController::class, 'getPrayerTimes']);

    //Iftar & Sehri Times API
    Route::get('/ramadan-times', [PrayerTimeController::class, 'getRamadanTimes']);
});

// Optional test route
Route::get('/ping', function () {
    return response()->json(['message' => 'API is working']);
});
