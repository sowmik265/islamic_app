<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Services\LocationService;
use Illuminate\Http\JsonResponse;

class LocationController extends Controller
{
    private LocationService $locationService;

    public function __construct(LocationService $locationService)
    {
        $this->locationService = $locationService;
    }

    public function getLocationInfo(LocationRequest $request): JsonResponse
    {
        $latitude  = $request->input('latitude');
        $longitude = $request->input('longitude');
        // $date      = $request->input('date');

        $data = $this->locationService->getLocationInfo($latitude, $longitude);

        return response()->json($data);
    }
}