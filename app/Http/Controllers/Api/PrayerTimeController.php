<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PrayerTimeRequest;
use App\Services\PrayerTimeService;
use Illuminate\Http\JsonResponse;

class PrayerTimeController extends Controller
{
    private PrayerTimeService $prayerTimeService;

    public function __construct(PrayerTimeService $prayerTimeService)
    {
        $this->prayerTimeService = $prayerTimeService;
    }

    /**
     * Normal prayer times
     */
    public function getPrayerTimes(PrayerTimeRequest $request): JsonResponse
    {
        $data = $this->prayerTimeService->calculatePrayerTimes(
            $request->latitude,
            $request->longitude,
            $request->date
        );

        return response()->json($data);
    }

    /**
     * Ramadan Sehri & Iftar times
     */
    public function getRamadanTimes(PrayerTimeRequest $request): JsonResponse
    {
        $data = $this->prayerTimeService->getRamadanTimes(
            $request->latitude,
            $request->longitude,
            $request->date,
            $request->input('timezone') // optional
        );

        return response()->json($data);
    }

}
