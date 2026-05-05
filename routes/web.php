<?php

use App\Http\Middleware\SetWebCountryFromRoute;
use App\Support\WebCountry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$registerFortify = function (): void {
    require base_path('routes/fortify-web.php');
};

$registerWebApp = function (): void {
    require base_path('routes/web-app-routes.php');
};

Route::middleware('web')->group(function () use ($registerFortify, $registerWebApp): void {
    Route::match(['get', 'post'], '/_boost/browser-logs', function () {
        return response()->json(['status' => 'ok'], 200);
    })->name('boost.browser-logs.fallback');

    $countryPattern = WebCountry::allowedSlugPattern();

    // Register country tree first so /{pk}/... wins over root /{slug}.
    Route::prefix('{country_slug}')
        ->where(['country_slug' => $countryPattern])
        ->middleware([SetWebCountryFromRoute::class])
        ->name('country.')
        ->group(function () use ($registerFortify, $registerWebApp): void {
            $registerFortify();
            $registerWebApp();
        });

    if (config('web.default_site_enabled', true)) {
        $registerFortify();
        $registerWebApp();
    } else {
        Route::any('/{path?}', function (Request $request, ?string $path = null) {
            $path = trim((string) $path, '/');
            $segments = $path === '' ? [] : explode('/', $path);
            $first = isset($segments[0]) ? strtolower((string) $segments[0]) : '';

            if ($first !== '' && WebCountry::segmentMatchesKnownCountry($first)) {
                abort(404);
            }

            $defaultSlug = strtolower((string) config('web.default_country_slug', 'pk'));
            $suffix = $path === '' ? '' : '/'.$path;
            $target = '/'.$defaultSlug.$suffix;

            if ($request->getQueryString()) {
                $target .= '?'.$request->getQueryString();
            }

            $status = $request->isMethod('GET') || $request->isMethod('HEAD') ? 302 : 307;

            return redirect($target, $status);
        })
            ->where('path', '^(?!admin(?:/|$)|up$|_boost/|storage/|build/).*$');
    }
});
