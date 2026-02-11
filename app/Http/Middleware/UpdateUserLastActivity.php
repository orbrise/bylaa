<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class UpdateUserLastActivity
{
    /** Consider user "online" if active within this many minutes. */
    public const ONLINE_WITHIN_MINUTES = 5;

    /** Throttle: update DB at most once per minute per user. */
    private const THROTTLE_MINUTES = 1;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $user = Auth::user();
        if ($user === null) {
            return $response;
        }

        $key = 'user_last_activity:' . $user->id;
        if (Cache::has($key)) {
            return $response;
        }

        try {
            $user->update(['last_activity_at' => now()]);
            Cache::put($key, true, now()->addMinutes(self::THROTTLE_MINUTES));
        } catch (\Throwable) {
            // Column may not exist yet if migration not run on this environment
        }

        return $response;
    }
}
