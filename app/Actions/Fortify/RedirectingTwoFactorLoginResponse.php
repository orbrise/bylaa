<?php

namespace App\Actions\Fortify;

use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\TwoFactorLoginResponse as TwoFactorLoginResponseContract;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

/**
 * After a valid 2FA code, redirect to the app home (or a safe intended URL).
 * Clears url.intended when it points at the 2FA challenge so users are not sent in a loop.
 */
class RedirectingTwoFactorLoginResponse implements TwoFactorLoginResponseContract
{
    public function toResponse($request): Response
    {
        $default = Fortify::redirects('login');

        if ($request->wantsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'success' => true,
                'redirect_url' => $default,
            ], 200);
        }

        $this->forgetUnsafeIntendedUrl($request);

        return redirect()->intended($default);
    }

    private function forgetUnsafeIntendedUrl(Request $request): void
    {
        $intended = $request->session()->get('url.intended');

        if (! is_string($intended)) {
            return;
        }

        if (str_contains($intended, 'two-factor-challenge')) {
            $request->session()->forget('url.intended');
        }
    }
}
