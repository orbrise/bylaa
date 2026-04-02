<?php

namespace App\Http\Middleware;

use App\Http\Middleware\Concerns\RedirectsAdminPermissionDenied;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    use RedirectsAdminPermissionDenied;

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        if ($admin->hasRole('Super Admin')) {
            return $next($request);
        }

        $flattened = [];
        foreach ($permissions as $p) {
            foreach (preg_split('/\s*,\s*/', $p) ?: [] as $part) {
                if ($part !== '') {
                    $flattened[] = $part;
                }
            }
        }

        if (! $admin->hasAnyPermission($flattened)) {
            return $this->redirectPermissionDenied($request, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }
}
