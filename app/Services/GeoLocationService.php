<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GeoLocationService
{
    /**
     * Resolve geolocation data for an incoming HTTP request.
     */
    public static function resolve(Request $request): array
    {
        $ip = $request->ip();

        // Check for Cloudflare country header if available
        $cfCountry = $request->header('CF-IPCountry');

        $isLocal = in_array($ip, ['127.0.0.1', '::1', 'localhost'])
            || str_starts_with($ip, '192.168.')
            || str_starts_with($ip, '10.')
            || preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ip);

        $cacheKey = 'geoip_' . md5($ip . ($isLocal ? '_local_host' : ''));

        return Cache::remember($cacheKey, now()->addDays(7), function () use ($ip, $isLocal, $cfCountry) {
            try {
                // When running locally, querying ip-api.com without IP returns the developer's real external IP & location!
                $endpoint = $isLocal ? 'http://ip-api.com/json/' : "http://ip-api.com/json/{$ip}";

                $response = Http::timeout(3)->get($endpoint);

                if ($response->successful()) {
                    $data = $response->json();
                    if (($data['status'] ?? '') === 'success') {
                        return [
                            'country' => $data['country'] ?? 'Rwanda',
                            'country_code' => strtoupper($data['countryCode'] ?? 'RW'),
                            'city' => $data['city'] ?? 'Kigali',
                            'region' => $data['regionName'] ?? '',
                            'ip' => $data['query'] ?? $ip,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('GeoLocationService lookup failed: ' . $e->getMessage());
            }

            // Fallback
            $code = $cfCountry ? strtoupper($cfCountry) : ($isLocal ? 'RW' : 'UN');
            return [
                'country' => $isLocal ? 'Rwanda' : ($code !== 'UN' ? $code : 'Unknown'),
                'country_code' => $code,
                'city' => $isLocal ? 'Kigali' : 'Unknown',
                'region' => $isLocal ? 'Kigali' : '',
                'ip' => $ip,
            ];
        });
    }

    /**
     * Convert an ISO 2-letter country code to a Unicode flag emoji.
     */
    public static function countryFlag(?string $code): string
    {
        if (!$code || strlen($code) !== 2) {
            return '🌐';
        }

        $code = strtoupper($code);
        if ($code === 'UN') {
            return '🌐';
        }

        $first = ord($code[0]) - 65 + 0x1F1E6;
        $second = ord($code[1]) - 65 + 0x1F1E6;

        return mb_chr($first, 'UTF-8') . mb_chr($second, 'UTF-8');
    }
}
