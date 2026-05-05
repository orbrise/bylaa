<?php

namespace App\Http\Middleware;

use App\Support\WebCountry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * When the root marketing site is disabled, send visitors to the default country prefix.
 */
class RedirectToCountryWhenDefaultSiteDisabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (config('web.default_site_enabled', true)) {
            return $next($request);
        }

        if (! $this->shouldProcess($request)) {
            return $next($request);
        }

        $path = trim($request->path(), '/');
        $segments = $path === '' ? [] : explode('/', $path);
        $first = isset($segments[0]) ? strtolower((string) $segments[0]) : '';

        if ($first !== '' && WebCountry::segmentMatchesKnownCountry($first)) {
            return $next($request);
        }

        $defaultSlug = (string) config('web.default_country_slug', 'pk');
        $suffix = $path === '' ? '' : '/'.$path;
        $target = '/'.$defaultSlug.$suffix;
        if ($request->getQueryString()) {
            $target .= '?'.$request->getQueryString();
        }

        $status = $request->isMethod('GET') || $request->isMethod('HEAD') ? 302 : 307;

        return redirect($target, $status);
    }

    private function shouldProcess(Request $request): bool
    {
        if (! in_array($request->method(), ['GET', 'HEAD', 'POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return false;
        }

        $path = $request->path();

        if ($path === 'up' || str_starts_with($path, 'admin')) {
            return false;
        }

        if (str_starts_with($path, '_boost/')) {
            return false;
        }

        if (str_starts_with($path, 'storage/') || str_starts_with($path, 'build/')) {
            return false;
        }

        return true;
    }
}
