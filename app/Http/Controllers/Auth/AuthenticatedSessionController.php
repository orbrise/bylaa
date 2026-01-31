<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController as FortifyAuthenticatedSessionController;
use Laravel\Fortify\Contracts\LogoutResponse;

class AuthenticatedSessionController extends FortifyAuthenticatedSessionController
{
    /**
     * Destroy an authenticated session.
     * Overridden to avoid session()->invalidate() which would also log out admin users
     * when a regular user logs out (both guards share the same session).
     */
    public function destroy(Request $request): LogoutResponse
    {
        $this->guard->logout();

        if ($request->hasSession()) {
            // Only regenerate CSRF token - do NOT invalidate() to preserve admin session
            $request->session()->regenerateToken();
        }

        return app(LogoutResponse::class);
    }
}
