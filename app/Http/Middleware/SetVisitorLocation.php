<?php

namespace App\Http\Middleware;

use App\Services\GeoLocationService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetVisitorLocation
{
    public function __construct(
        protected GeoLocationService $geoLocation
    ) {}

    /**
     * Resolve visitor IP and location once per session (API called at most once per IP per cache TTL).
     * Only runs for non-admin routes so we can show location-based ads to regular users later.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (str_starts_with($request->path(), 'admin')) {
            return $next($request);
        }

        if (! $request->session()->has('visitor_geo')) {
            $location = $this->geoLocation->getLocationForRequest($request);
            $request->session()->put('visitor_geo', $location);
        }

        return $next($request);
    }
}
