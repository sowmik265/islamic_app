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

    // Dynamic prayer times API
    public function getPrayerTimes(PrayerTimeRequest $request): JsonResponse
    {
        $data = $this->prayerService->calculatePrayerTimes(
            $request->latitude,
            $request->longitude,
            $request->date
        );

        return response()->json($data);
    }

    // Prohibited prayer times API
    public function getProhibitedTimes(PrayerTimeRequest $request): JsonResponse
    {
        $data = $this->prayerService->getProhibitedTimes(
            $request->latitude,
            $request->longitude,
            $request->date
        );

        return response()->json($data);
    }
}
