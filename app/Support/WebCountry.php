<?php

namespace App\Support;

use App\Models\Country;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

final class WebCountry
{
    private const CACHE_KEY = 'web_country_url_slug_regex';

    /**
     * Regex fragment (no delimiters) for Route::where('country_slug', ...).
     */
    public static function allowedSlugPattern(): string
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            if (! Schema::hasTable('countries')) {
                return preg_quote((string) config('web.default_country_slug', 'pk'), '/');
            }

            $slugs = Country::query()
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->pluck('slug')
                ->map(fn ($s) => strtolower((string) $s))
                ->merge(
                    Country::query()
                        ->whereNotNull('iso_code')
                        ->pluck('iso_code')
                        ->map(fn ($s) => strtolower((string) $s))
                )
                ->unique()
                ->filter()
                ->values();

            if ($slugs->isEmpty()) {
                return preg_quote((string) config('web.default_country_slug', 'pk'), '/');
            }

            return $slugs->map(fn ($s) => preg_quote($s, '/'))->implode('|');
        });
    }

    public static function flushRoutePatternCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function findByUrlSegment(string $segment): ?Country
    {
        if (! Schema::hasTable('countries')) {
            return null;
        }

        $segment = strtolower($segment);

        return Country::query()
            ->where(function ($q) use ($segment) {
                $q->whereRaw('LOWER(slug) = ?', [$segment])
                    ->orWhereRaw('LOWER(iso_code) = ?', [$segment]);
            })
            ->first();
    }

    public static function segmentMatchesKnownCountry(string $segment): bool
    {
        return self::findByUrlSegment($segment) !== null;
    }
}
