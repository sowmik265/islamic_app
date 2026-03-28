<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class PrayerTimeService
{
    protected string $aladhanApi = 'https://api.aladhan.com/v1/timings/';

    /**
     * Fetch prayer times
     */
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
     * Ramadan Sehri & Iftar times
     */
    public function getRamadanTimes(
        float $lat,
        float $lon,
        ?string $date = null,
        ?string $timezone = null
    ): array {
        $date = $date ?? now()->toDateString();
        $timezone = $timezone ?? config('app.timezone'); // fallback

        $prayerData = $this->calculatePrayerTimes($lat, $lon, $date);

        if (empty($prayerData)) {
            return [];
        }

        // Parse Fajr & Maghrib with timezone
        $fajr = Carbon::parse($prayerData['timings']['fajr'], $timezone);
        $maghrib = Carbon::parse($prayerData['timings']['maghrib'], $timezone);
        $now = now()->setTimezone($timezone);

        // Determine remaining Sehri time
        if ($now->toDateString() === $date) {
            // Today
            $sehriRemaining = $now->lessThan($fajr)
                ? $now->diff($fajr)->format('%H:%I:%S')
                : '00:00:00';
            $sehriLabel = $now->lessThan($fajr) ? 'Remaining Sehri' : 'Sehri Ended';
        } elseif ($now->toDateString() < $date) {
            // Future
            $sehriRemaining = null;
            $sehriLabel = 'Sehri time will be available on this day';
        } else {
            // Past
            $sehriRemaining = null;
            $sehriLabel = 'Sehri has already passed';
        }

        return [
            'sehri' => [
                'last_time' => $fajr->format('h:i A'),
                'label' => 'Today Sehri Last',
            ],
            'iftar' => [
                'start_time' => $maghrib->format('h:i A'),
                'label' => 'Today Iftar Start',
            ],
            'remaining_time' => [
                'sehri_remaining' => $sehriRemaining,
                'label' => $sehriLabel,
            ],
        ];
    }

    /**
     * Prohibited prayer times
     */
    private function getProhibitedTimesFromTimings(array $timings): array
    {
        $sunrise = Carbon::parse($timings['Sunrise']);
        $dhuhr = Carbon::parse($timings['Dhuhr']);
        $asr = Carbon::parse($timings['Asr']);
        $sunset = Carbon::parse($timings['Sunset']);

        return [
            'after_fajr' => [
                'start' => $timings['Fajr'],
                'end' => $sunrise->copy()->addMinutes(15)->format('H:i'),
            ],
            'zenith' => [
                'start' => $dhuhr->copy()->subMinutes(10)->format('H:i'),
                'end' => $timings['Dhuhr'],
            ],
            'after_asr' => [
                'start' => $timings['Asr'],
                'end' => $sunset->copy()->addMinutes(15)->format('H:i'),
            ],
        ];
    }
}