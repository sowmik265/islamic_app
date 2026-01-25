<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class PrayerTimeService
{
    protected string $aladhanApi = 'https://api.aladhan.com/v1/timings/';

    public function calculatePrayerTimes(
        float $lat,
        float $lon,
        ?string $date = null
    ): array {
        $date = $date ?? now()->toDateString();

        $response = Http::get($this->aladhanApi . $date, [
            'latitude' => $lat,
            'longitude' => $lon,
            'method' => 2, // Muslim World League
        ]);

        if (!$response->successful()) {
            return [];
        }

        $timings = $response->json('data.timings');

        return [
            'timings' => [
                'fajr' => $timings['Fajr'],
                'sunrise' => $timings['Sunrise'],
                'dhuhr' => $timings['Dhuhr'],
                'asr' => $timings['Asr'],
                'sunset' => $timings['Sunset'],
                'maghrib' => $timings['Maghrib'],
                'isha' => $timings['Isha'],
            ],
            'prohibited_times' => $this->getProhibitedTimesFromTimings($timings),
        ];
    }

    /**
     * REAL prohibited time calculation
     */
    private function getProhibitedTimesFromTimings(array $timings): array
    {
        $sunrise = Carbon::parse($timings['Sunrise']);
        $dhuhr = Carbon::parse($timings['Dhuhr']);
        $asr = Carbon::parse($timings['Asr']);
        $sunset = Carbon::parse($timings['Sunset']);

        return [
            // After Fajr until sun rises completely
            'after_fajr' => [
                'start' => $timings['Fajr'],
                'end' => $sunrise->copy()->addMinutes(15)->format('H:i'),
            ],

            // Solar noon (zawal)
            'zenith' => [
                'start' => $dhuhr->copy()->subMinutes(10)->format('H:i'),
                'end' => $timings['Dhuhr'],
            ],

            // After Asr until sunset
            'after_asr' => [
                'start' => $timings['Asr'],
                'end' => $sunset->copy()->addMinutes(15)->format('H:i'),
            ],
        ];
    }
}