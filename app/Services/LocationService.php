<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LocationService
{
    /**
     * Get city and country from latitude and longitude
     */
    public function getLocationInfo(float $latitude, float $longitude): array
    {
        $url = "https://nominatim.openstreetmap.org/reverse?lat={$latitude}&lon={$longitude}&format=json";

        $response = Http::withHeaders([
            'User-Agent' => 'Islamic_App/1.0 (sowmik268@gmail.com)'
        ])->get($url);

        $city = 'Unknown';
        $country = 'Unknown';

        if ($response->successful()) {
            $json = $response->json();
            $address = $json['address'] ?? [];

            $city = $address['city'] ?? $address['town'] ?? $address['village'] ?? 'Unknown';
            $country = $address['country'] ?? 'Unknown';
        }

        return [
            'city' => $city,
            'country' => $country,
            'hijri_date' => $this->calculateHijriDate(),  // still placeholder
            'gregorian_date' => date('Y-m-d'),            // always today
        ];
    }

    /**
     * Generate Hijri date (placeholder)
     */
    private function calculateHijriDate(): string
    {
        // Set timezone to Dhaka
        $date = new \DateTime('now', new \DateTimeZone('Asia/Dhaka'));

        // IntlDateFormatter using Islamic calendar
        $formatter = new \IntlDateFormatter(
            'en_US@calendar=islamic',       // Islamic calendar
            \IntlDateFormatter::LONG,       // Long format (e.g., Rajab 20, 1447)
            \IntlDateFormatter::NONE,       // No time
            'Asia/Dhaka',                    // Timezone
            \IntlDateFormatter::TRADITIONAL // Use traditional Islamic calendar
        );

        // Format the date
        $hijriDate = $formatter->format($date);

        // Remove AD/BC if present
        $hijriDate = preg_replace('/AD|BC/', '', $hijriDate);

        // Only append AH if not already present
        if (!str_contains($hijriDate, 'AH')) {
            $hijriDate = trim($hijriDate) . ' AH';
        }
        return trim($hijriDate);
    }
}