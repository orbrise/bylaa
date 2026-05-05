<?php

namespace App\Actions\Fortify;

use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse;
use Symfony\Component\HttpFoundation\Response;

class AuthenticatedLoginResponse implements LoginResponse
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function toResponse($request): Response
    {
        // If it's an AJAX request without Inertia headers, return JSON instead of redirecting
        // This allows the frontend to handle 2FA in a modal instead of full page redirect
        if ($request->wantsJson() && ! $request->header('X-Inertia')) {
            // Normal successful login (user is authenticated)
            // Note: If 2FA was required, this method wouldn't be called - Fortify redirects before authentication
            return response()->json([
                'success' => true,
                'redirect_url' => web_route('home'),
            ], 200);
        }

        // Default Fortify behavior - redirect (for non-AJAX requests or Inertia requests)
        return redirect()->intended(web_route('home'));
    }
}
