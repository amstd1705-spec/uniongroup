<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class CurrencyRate
{
    public const FALLBACK_USD_TO_IDR = 16000.0;
    private const CACHE_KEY = 'icsolt:usd_to_idr_live';
    private const LAST_KNOWN_CACHE_KEY = 'icsolt:usd_to_idr_last_known';

    /**
     * Fetch live USD -> IDR exchange rate with 6-hour cache and safe fallback.
     *
     * @return array{rate: float, source: string, updated_at: string|null, is_live: bool}
     */
    public static function usdToIdrInfo(): array
    {
        $cached = Cache::get(self::CACHE_KEY);
        if (is_array($cached) && ! empty($cached['rate']) && (float) $cached['rate'] >= 10000) {
            return $cached;
        }

        $fetched = self::fetchFromProviders();
        if ($fetched !== null) {
            Cache::put(self::CACHE_KEY, $fetched, now()->addHours(6));
            Cache::forever(self::LAST_KNOWN_CACHE_KEY, $fetched);

            return $fetched;
        }

        $lastKnown = Cache::get(self::LAST_KNOWN_CACHE_KEY);
        if (is_array($lastKnown) && ! empty($lastKnown['rate']) && (float) $lastKnown['rate'] >= 10000) {
            $lastKnown['is_live'] = false;

            return $lastKnown;
        }

        return [
            'rate' => self::FALLBACK_USD_TO_IDR,
            'source' => 'default',
            'updated_at' => null,
            'is_live' => false,
        ];
    }

    public static function usdToIdrRate(): float
    {
        return (float) (self::usdToIdrInfo()['rate'] ?? self::FALLBACK_USD_TO_IDR);
    }

    /**
     * Convert USD to IDR rounded to nearest Rp 1.000 so the 3-digit unique transfer code remains unambiguous.
     */
    public static function usdToIdr(int|float $usd): int
    {
        $rate = self::usdToIdrRate();

        return (int) (round(($usd * $rate) / 1000) * 1000);
    }

    /**
     * @return array{rate: float, source: string, updated_at: string|null, is_live: bool}|null
     */
    private static function fetchFromProviders(): ?array
    {
        $providers = [
            [
                'url' => 'https://open.er-api.com/v6/latest/USD',
                'source' => 'ExchangeRate-API',
                'extract' => fn (array $data): ?float => isset($data['rates']['IDR']) ? (float) $data['rates']['IDR'] : null,
            ],
            [
                'url' => 'https://api.frankfurter.app/latest?from=USD&to=IDR',
                'source' => 'Frankfurter (ECB)',
                'extract' => fn (array $data): ?float => isset($data['rates']['IDR']) ? (float) $data['rates']['IDR'] : null,
            ],
        ];

        foreach ($providers as $provider) {
            try {
                $response = Http::timeout(3)
                    ->connectTimeout(2)
                    ->acceptJson()
                    ->get($provider['url']);

                if (! $response->successful()) {
                    continue;
                }

                $json = $response->json();
                if (! is_array($json)) {
                    continue;
                }

                $rate = ($provider['extract'])($json);
                if ($rate !== null && $rate >= 10000 && $rate <= 50000) {
                    return [
                        'rate' => round($rate, 2),
                        'source' => $provider['source'],
                        'updated_at' => now()->format('d M Y H:i'),
                        'is_live' => true,
                    ];
                }
            } catch (Throwable $e) {
                Log::info('CurrencyRate provider skipped (' . $provider['source'] . '): ' . $e->getMessage());
            }
        }

        return null;
    }
}
