<?php

namespace App\Http\Middleware;

use App\Http\Middleware\Concerns\RedirectsAdminPermissionDenied;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    use RedirectsAdminPermissionDenied;

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        if (! $admin->hasAnyRole($roles)) {
            return $this->redirectPermissionDenied($request, 'You do not have the required role for this action.');
        }

        return $next($request);
    }
}
