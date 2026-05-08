<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Allows Cloudflare (and browsers) to cache GET responses for guests on
 * public marketing pages. Logged-in users always get private/no-store so
 * they never see another user's payload.
 *
 * Inertia partial responses (X-Inertia: true) carry per-user props and are
 * also marked private — the full HTML on the first visit gets the public
 * caching headers instead, which is where the TTFB win is.
 *
 * Adds a Server-Timing: app;dur=... header so we can see the PHP-side
 * processing time in the browser DevTools without external profilers.
 */
class PublicHttpCache
{
    /**
     * Path prefixes that must never be edge-cached. Anything else under the
     * public web (listing slugs, category pages, ad details, seller profiles,
     * etc.) is cacheable when the visitor is a guest with no Inertia partial.
     */
    private const PRIVATE_PREFIXES = [
        'admin',
        'my-account',
        'post-ad',
        'post',
        'cart',
        'checkout',
        'auth',
        'login',
        'register',
        'logout',
        'forgot-password',
        'reset-password',
        'verify-email',
        'two-factor',
        'wishlist',
        'chat',
        'follow',
        'search-alert',
        'visitor-location',
        'api',
    ];

    /** Edge TTL in seconds (Cloudflare). */
    private const S_MAXAGE = 600;

    /** Browser TTL in seconds. */
    private const MAX_AGE = 120;

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isCrossSiteFrameRequest($request)) {
            return response('Framing not allowed.', 403)
                ->header('Content-Type', 'text/plain; charset=UTF-8')
                ->header('X-Frame-Options', 'SAMEORIGIN')
                ->header('Content-Security-Policy', "frame-ancestors 'self'");
        }

        $start = microtime(true);

        /** @var Response $response */
        $response = $next($request);

        // Prevent third-party sites from loading pages in iframes.
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Modern equivalent for iframe embedding policy.
        $response->headers->set('Content-Security-Policy', "frame-ancestors 'self'");

        $durationMs = (int) round((microtime(true) - $start) * 1000);
        $response->headers->set('Server-Timing', sprintf('app;dur=%d', $durationMs));

        if ($request->getMethod() !== 'GET' && $request->getMethod() !== 'HEAD') {
            return $response;
        }

        if ($request->user() || $request->user('admin')) {
            // Authenticated requests must never be cached at the edge.
            $response->headers->set('Cache-Control', 'private, no-store');

            return $response;
        }

        if ($request->header('X-Inertia')) {
            // Inertia partial requests still depend on session — not safe to share.
            $response->headers->set('Cache-Control', 'private, no-store');

            return $response;
        }

        if (! $response->isSuccessful()) {
            return $response;
        }

        if (! $this->isCacheablePath($request)) {
            return $response;
        }

        $response->headers->set(
            'Cache-Control',
            sprintf(
                'public, max-age=%d, s-maxage=%d, stale-while-revalidate=%d',
                self::MAX_AGE,
                self::S_MAXAGE,
                self::S_MAXAGE
            )
        );

        // Vary: Cookie causes Cloudflare to bypass cache (cookie space is unbounded
        // so it would never get a hit). We've already short-circuited Inertia partial
        // and authenticated requests above, and the Cloudflare Cache Rule handles
        // cookie-key normalization on its side, so a plain Accept-Encoding Vary is
        // safe and sufficient here.
        $response->headers->set('Vary', 'Accept-Encoding');

        // Cloudflare (and any RFC-compliant cache) bypasses cache when the response
        // carries Set-Cookie. Laravel issues laravel_session and XSRF-TOKEN on every
        // guest request — strip them on cacheable responses so the edge will store
        // them. Login/post/cart paths aren't cacheable (see PRIVATE_PREFIXES) so the
        // session/CSRF cookies are still issued there.
        $response->headers->remove('Set-Cookie');

        return $response;
    }

    private function isCrossSiteFrameRequest(Request $request): bool
    {
        $destination = strtolower((string) $request->headers->get('Sec-Fetch-Dest', ''));
        if (! in_array($destination, ['iframe', 'frame'], true)) {
            return false;
        }

        $site = strtolower((string) $request->headers->get('Sec-Fetch-Site', ''));
        if (in_array($site, ['cross-site'], true)) {
            return true;
        }

        // Some clients/proxies may omit Sec-Fetch-Site. Fallback to Referer host check.
        $referer = (string) $request->headers->get('Referer', '');
        if ($referer === '') {
            return false;
        }

        $refererHost = parse_url($referer, PHP_URL_HOST);
        $requestHost = $request->getHost();

        if (! is_string($refererHost) || $refererHost === '' || $requestHost === '') {
            return false;
        }

        return strcasecmp($refererHost, $requestHost) !== 0;
    }

    private function isCacheablePath(Request $request): bool
    {
        $path = trim($request->path(), '/');

        if ($path === '') {
            return true;
        }

        foreach (self::PRIVATE_PREFIXES as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return false;
            }
        }

        return true;
    }
}
