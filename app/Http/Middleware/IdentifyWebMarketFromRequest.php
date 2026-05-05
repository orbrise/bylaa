<?php

namespace App\Http\Middleware;

use App\Support\WebCountry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Marks whether the request targets the country-prefixed site (first path segment is a known country).
 */
class IdentifyWebMarketFromRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        if (str_starts_with($request->path(), 'admin')) {
            return $next($request);
        }

        $parts = array_values(array_filter(explode('/', trim($request->path(), '/'))));
        $first = isset($parts[0]) ? strtolower((string) $parts[0]) : '';

        if ($first !== '' && WebCountry::segmentMatchesKnownCountry($first)) {
            $request->attributes->set('web_market', 'country');
            $request->attributes->set('web_country_slug', $first);
        } elseif (config('web.default_site_enabled', true)) {
            $request->attributes->set('web_market', 'root');
        } else {
            $request->attributes->set('web_market', 'country');
            $request->attributes->set('web_country_slug', strtolower((string) config('web.default_country_slug', 'pk')));
        }

        return $next($request);
    }
}
