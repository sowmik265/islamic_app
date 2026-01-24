<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\PrayerTimeController;

Route::prefix('v1')->group(function () {

    // Location & Date API
    Route::post('/location-info', [LocationController::class, 'getLocationInfo']);

    // Prayer Time API
    Route::get('/prayer-times', [PrayerTimeController::class, 'getPrayerTimes']);

    // Prohibited Prayer Times API
    Route::get('/prohibited-prayer-times', [PrayerTimeController::class, 'getProhibitedTimes']);
});

// Optional test route
Route::get('/ping', function () {
    return response()->json(['message' => 'API is working']);
});
