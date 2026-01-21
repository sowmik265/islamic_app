<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    public function getLocationInfo(LocationRequest $request): JsonResponse
    {
        $city = "Dhaka"; // Replace with real geo API if needed
        $country = "Bangladesh";

        $hijri_date = "Rajab 16, 1447 AH"; // Optional: dynamic calculation
        $gregorian_date = $request->input('date', date('Y-m-d'));

        return response()->json([
            'city' => $city,
            'country' => $country,
            'hijri_date' => $hijri_date,
            'gregorian_date' => $gregorian_date,
        ]);
    }
}
