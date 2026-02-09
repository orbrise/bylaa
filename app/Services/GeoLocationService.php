<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeoLocationService
{
    public function __construct(
        protected string $apiUrl,
        protected int $cacheTtlMinutes
    ) {}

    /**
     * Get visitor location from IP. Uses session first, then cache by IP, then API.
     * Call this once per session; result is stored in session by middleware.
     *
     * @return array{ip: string, country: string|null, country_code: string|null, region: string|null, city: string|null, lat: float|null, lng: float|null, timezone: string|null}|null
     */
    public function getLocationForRequest(Request $request): ?array
    {
        $ip = $this->getClientIp($request);

        // Skip for localhost / private IPs to avoid unnecessary API calls
        if ($this->isLocalOrPrivateIp($ip)) {
            return $this->defaultLocalLocation($ip);
        }

        $cacheKey = 'geo_ip_' . md5($ip);

        $location = Cache::remember($cacheKey, $this->cacheTtlMinutes * 60, function () use ($ip) {
            return $this->fetchFromApi($ip);
        });

        return $location;
    }

    /**
     * Resolve client IP from request (handles proxies).
     */
    public function getClientIp(Request $request): string
    {
        return $request->header('CF-Connecting-IP')
            ?? $request->header('X-Real-IP')
            ?? $request->header('X-Forwarded-For')
            ?? $request->ip()
            ?? '127.0.0.1';
    }

    /**
     * Check if IP is local or private (no need to call external API).
     */
    protected function isLocalOrPrivateIp(string $ip): bool
    {
        return $ip === '127.0.0.1'
            || $ip === '::1'
            || str_starts_with($ip, '10.')
            || str_starts_with($ip, '172.')
            || str_starts_with($ip, '192.168.');
    }

    /**
     * Default location when IP is local/private (e.g. development).
     */
    protected function defaultLocalLocation(string $ip): array
    {
        return [
            'ip' => $ip,
            'country' => null,
            'country_code' => null,
            'region' => null,
            'city' => null,
            'lat' => null,
            'lng' => null,
            'timezone' => null,
        ];
    }

    /**
     * Call IP geolocation API and return normalized array.
     *
     * @return array{ip: string, country: string|null, country_code: string|null, region: string|null, city: string|null, lat: float|null, lng: float|null, timezone: string|null}|null
     */
    protected function fetchFromApi(string $ip): ?array
    {
        $url = str_replace('{ip}', $ip, $this->apiUrl);
        $fields = 'status,message,country,countryCode,region,regionName,city,lat,lon,timezone,query';

        try {
            $response = Http::timeout(5)->get($url, ['fields' => $fields]);

            if (! $response->successful()) {
                Log::warning('GeoLocation API request failed', ['ip' => $ip, 'status' => $response->status()]);
                return null;
            }

            $data = $response->json();
            if (($data['status'] ?? '') !== 'success') {
                Log::debug('GeoLocation API returned non-success', ['ip' => $ip, 'message' => $data['message'] ?? '']);
                return null;
            }

            return [
                'ip' => $data['query'] ?? $ip,
                'country' => $data['country'] ?? null,
                'country_code' => $data['countryCode'] ?? null,
                'region' => $data['regionName'] ?? $data['region'] ?? null,
                'city' => $data['city'] ?? null,
                'lat' => isset($data['lat']) ? (float) $data['lat'] : null,
                'lng' => isset($data['lon']) ? (float) $data['lon'] : null,
                'timezone' => $data['timezone'] ?? null,
            ];
        } catch (\Throwable $e) {
            Log::warning('GeoLocation API error: ' . $e->getMessage(), ['ip' => $ip]);
            return null;
        }
    }
}
