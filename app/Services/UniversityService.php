<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UniversityService
{
    /**
     * Gets the list of university names (from Cache or API).
     */
    public function getNames(): array
    {
        $country = config('services.universities.country');
        $url = config('services.universities.url');

        return Cache::remember("universities_{$country}", 86400, function () use ($url, $country) {
            
            $response = Http::get($url, [
                'country' => $country,
            ]);

            if ($response->failed()) {
                return [];
            }

            return collect($response->json())
                ->pluck('name')
                ->sort()
                ->values()
                ->toArray();
        });
    }

    /**
     * Validates if a university name exists in the official list.
     */
    public function isValid(string $universityName): bool
    {
        $universities = $this->getNames();
        return in_array($universityName, $universities);
    }
}