<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\IdentifyWebMarketFromRequest;
use App\Http\Middleware\PublicHttpCache;
use App\Http\Middleware\RedirectToCountryWhenDefaultSiteDisabled;
use App\Http\Middleware\SetVisitorLocation;
use App\Http\Middleware\UpdateUserLastActivity;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        then: function () {
            // Load admin routes first so /admin is not matched by web catch-all /{slug}
            Route::middleware('web')
                ->group(base_path('routes/admin.php'));
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        // Redirect to admin login when admin guard fails, user login otherwise
        $middleware->redirectGuestsTo(function (Request $request) {
            if (str_starts_with($request->path(), 'admin')) {
                return route('admin.login');
            }
            if ($request->attributes->get('web_market') === 'country' && ($slug = $request->attributes->get('web_country_slug'))) {
                return route('country.login', ['country_slug' => $slug]);
            }

            return route('login');
        });

        $middleware->web(prepend: [
            RedirectToCountryWhenDefaultSiteDisabled::class,
            IdentifyWebMarketFromRequest::class,
        ]);

        $middleware->web(append: [
            HandleAppearance::class,
            UpdateUserLastActivity::class,
            SetVisitorLocation::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        // PublicHttpCache must run OUTSIDE the web group so it observes the response
        // *after* StartSession / AddQueuedCookiesToResponse / EncryptCookies have run.
        // Inside the web group it would remove Set-Cookie before those middlewares
        // re-add it, defeating Cloudflare-edge caching for guests.
        $middleware->append(PublicHttpCache::class);

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
            'admin.permission' => \App\Http\Middleware\EnforceAdminRoutePermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (\Illuminate\Http\Exceptions\ThrottleRequestsException $e, $request) {
            if (str_starts_with($request->path(), 'admin')) {
                return redirect()->route('admin.login')
                    ->with('error', 'Too many login attempts. Please wait a minute and try again.');
            }
            if (str_contains($request->path(), 'login') || $request->routeIs('login') || $request->routeIs('country.login')) {
                return redirect()->to(
                    $request->attributes->get('web_market') === 'country' && ($slug = $request->attributes->get('web_country_slug'))
                        ? route('country.login', ['country_slug' => $slug])
                        : route('login')
                )
                    ->with('error', 'Too many login attempts. Please wait a minute and try again.');
            }
        });

        // 404 page with web design for non-admin routes (Inertia)
        $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
            if (str_starts_with($request->path(), 'admin')) {
                return null; // use Laravel default 404 for admin
            }
            if ($request->header('X-Inertia') || $request->acceptsHtml()) {
                $page = \App\Models\Page::where('slug', 'not-found')->first();
                $pageContent = $page ? $page->toPageContentArray() : null;

                return Inertia::render('web/NotFound', ['pageContent' => $pageContent])
                    ->toResponse($request)
                    ->setStatusCode(404);
            }

            return null;
        });
    })->create();
