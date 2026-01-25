<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PrayerTimeRequest;
use App\Services\PrayerTimeService;
use Illuminate\Http\JsonResponse;

class PrayerTimeController extends Controller
{
    protected PrayerTimeService $prayerService;

    public function __construct(PrayerTimeService $prayerService)
    {
        $this->prayerService = $prayerService;
    }

    /**
     * Get prayer times along with prohibited times
     */
    public function getPrayerTimes(PrayerTimeRequest $request): JsonResponse
    {
        $data = $this->prayerService->calculatePrayerTimes(
            $request->input('latitude'),
            $request->input('longitude'),
            $request->input('date') // nullable, service handles default
        );

        return response()->json($data);
    }
}