<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PrayerTimeService
{
    protected string $aladhanApi = 'https://api.aladhan.com/v1/timings/';

    // Get dynamic prayer times from Aladhan API
    public function calculatePrayerTimes(float $lat, float $lon, string $date): array
    {
        $response = Http::get($this->aladhanApi, [
            'latitude' => $lat,
            'longitude' => $lon,
            'date' => $date,
            'method' => 2, // Muslim World League method
        ]);

        if ($response->successful()) {
            $data = $response->json()['data']['timings'];
            return [
                'fajr' => ['start' => $data['Fajr'], 'end' => $data['Sunrise']],
                'dhuhr' => ['start' => $data['Dhuhr'], 'end' => $data['Asr']],
                'asr' => ['start' => $data['Asr'], 'end' => $data['Maghrib']],
                'maghrib' => ['start' => $data['Maghrib'], 'end' => $data['Isha']],
                'isha' => ['start' => $data['Isha'], 'end' => $data['Fajr']],
            ];
        }

        return []; // fallback empty
    }

    // Get prohibited times
    public function getProhibitedTimes(float $lat, float $lon, string $date): array
    {
        return [
            'dawn' => ['start' => '05:00', 'end' => '06:00'],
            'afternoon' => ['start' => '12:00', 'end' => '12:30'],
            'evening' => ['start' => '18:00', 'end' => '18:20'],
        ];
    }
}
