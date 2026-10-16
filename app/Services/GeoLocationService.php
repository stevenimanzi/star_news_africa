<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class GeoLocationService
{
    /**
     * Map of common ISO 3166-1 alpha-2 country codes to English country names.
     */
    protected static array $countryNames = [
        'RW' => 'Rwanda',
        'UG' => 'Uganda',
        'KE' => 'Kenya',
        'TZ' => 'Tanzania',
        'BI' => 'Burundi',
        'CD' => 'DR Congo',
        'SS' => 'South Sudan',
        'ET' => 'Ethiopia',
        'SO' => 'Somalia',
        'NG' => 'Nigeria',
        'GH' => 'Ghana',
        'ZA' => 'South Africa',
        'EG' => 'Egypt',
        'MA' => 'Morocco',
        'US' => 'United States',
        'GB' => 'United Kingdom',
        'CA' => 'Canada',
        'FR' => 'France',
        'BE' => 'Belgium',
        'DE' => 'Germany',
        'NL' => 'Netherlands',
        'SE' => 'Sweden',
        'NO' => 'Norway',
        'CH' => 'Switzerland',
        'IT' => 'Italy',
        'ES' => 'Spain',
        'CN' => 'China',
        'IN' => 'India',
        'AE' => 'United Arab Emirates',
        'SA' => 'Saudi Arabia',
        'AU' => 'Australia',
        'JP' => 'Japan',
    ];

    /**
     * Resolve geolocation data for an incoming HTTP request.
     * Zero-latency when CF-IPCountry or server GeoIP headers are present.
     */
    public static function resolve(Request $request): array
    {
        $ip = $request->ip() ?? '127.0.0.1';

        // Check for Cloudflare or reverse proxy country headers first (zero HTTP latency)
        $cfCountry = $request->header('CF-IPCountry')
            ?: $request->server('HTTP_CF_IPCOUNTRY')
            ?: $request->server('GEOIP_COUNTRY_CODE')
            ?: $request->header('X-Country-Code');

        if (!empty($cfCountry) && strlen($cfCountry) === 2 && strtoupper($cfCountry) !== 'XX') {
            $code = strtoupper($cfCountry);
            $country = self::$countryNames[$code] ?? $code;
            return [
                'country'      => $country,
                'country_code' => $code,
                'city'         => $code === 'RW' ? 'Kigali' : 'Unknown',
                'region'       => $code === 'RW' ? 'Kigali' : '',
                'ip'           => $ip,
            ];
        }

        $isLocal = in_array($ip, ['127.0.0.1', '::1', 'localhost'])
            || str_starts_with($ip, '192.168.')
            || str_starts_with($ip, '10.')
            || preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ip);

        if ($isLocal) {
            return [
                'country'      => 'Rwanda',
                'country_code' => 'RW',
                'city'         => 'Kigali',
                'region'       => 'Kigali',
                'ip'           => $ip,
            ];
        }

        $cacheKey = 'geoip_' . md5($ip);

        return Cache::remember($cacheKey, now()->addDays(7), function () use ($ip) {
            try {
                // Short 1s timeout to never hang background workers
                $response = Http::timeout(1)->get("http://ip-api.com/json/{$ip}");

                if ($response->successful()) {
                    $data = $response->json();
                    if (($data['status'] ?? '') === 'success') {
                        return [
                            'country'      => $data['country'] ?? 'Rwanda',
                            'country_code' => strtoupper($data['countryCode'] ?? 'RW'),
                            'city'         => $data['city'] ?? 'Kigali',
                            'region'       => $data['regionName'] ?? '',
                            'ip'           => $data['query'] ?? $ip,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                // Ignore timeout / DNS errors silently to keep server fast
            }

            // Safe fallback
            return [
                'country'      => 'Rwanda',
                'country_code' => 'RW',
                'city'         => 'Kigali',
                'region'       => 'Kigali',
                'ip'           => $ip,
            ];
        });
    }

    /**
     * Get the Flag CDN image URL for an ISO 2-letter country code.
     */
    public static function countryFlagUrl(?string $code): string
    {
        if (!$code || strlen($code) !== 2) {
            return 'https://flagcdn.com/w40/un.png';
        }

        $code = strtolower($code);
        return "https://flagcdn.com/w40/{$code}.png";
    }

    /**
     * Render an HTML img element for the country flag.
     * Works consistently across all operating systems including Windows laptops and PCs.
     */
    public static function countryFlagImg(?string $code, int $width = 20, int $height = 14, string $class = 'country-flag-sm'): string
    {
        $safeCode = strtoupper($code ?: 'UN');
        $url = self::countryFlagUrl($code);
        $url2x = str_replace('/w40/', '/w80/', $url);

        return '<img src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" ' .
               'srcset="' . htmlspecialchars($url2x, ENT_QUOTES, 'UTF-8') . ' 2x" ' .
               'width="' . $width . '" height="' . $height . '" ' .
               'alt="' . htmlspecialchars($safeCode, ENT_QUOTES, 'UTF-8') . '" ' .
               'class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '" ' .
               'loading="lazy" onerror="this.style.display=\'none\'">';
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
