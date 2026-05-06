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
 */
class PublicHttpCache
{
    /** Path prefixes considered "public" for caching purposes. */
    private const PUBLIC_PATHS = [
        '/',
        'blog',
        'page',
        'contact-us',
        'privacy-policy',
        'terms',
        'anti-scam',
        'sitemap',
    ];

    /** Edge TTL in seconds (Cloudflare). */
    private const S_MAXAGE = 600;

    /** Browser TTL in seconds. */
    private const MAX_AGE = 120;

    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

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
        $response->headers->set('Vary', 'Accept-Encoding, Cookie, X-Inertia');

        return $response;
    }

    private function isCacheablePath(Request $request): bool
    {
        $path = trim($request->path(), '/');

        if ($path === '') {
            return true;
        }

        if (str_starts_with($path, 'admin')) {
            return false;
        }

        foreach (self::PUBLIC_PATHS as $prefix) {
            if ($prefix === '/') {
                continue;
            }
            if ($path === $prefix || str_starts_with($path, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }
}
