<?php

namespace App\Http\Middleware;

use App\Support\WebCountry;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetWebCountryFromRoute
{
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('country_slug');

        if (! is_string($slug) || $slug === '') {
            return $next($request);
        }

        $country = WebCountry::findByUrlSegment($slug);

        if (! $country) {
            abort(404);
        }

        $canonicalSlug = strtolower((string) ($country->slug ?: $country->iso_code));

        URL::defaults(['country_slug' => $canonicalSlug]);

        $request->attributes->set('web_country', $country);
        $request->attributes->set('web_country_slug', $canonicalSlug);
        $request->attributes->set('web_market', 'country');

        app()->instance('web.country', $country);

        return $next($request);
    }
}
