<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AdminLoginController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLoginForm(Request $request): Response
    {
        return Inertia::render('admin/Auth/Signin', [
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Handle admin login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $admin = Auth::guard('admin')->user();

            // Check if admin is active
            if (! $admin->is_active) {
                Auth::guard('admin')->logout();

                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $intended = $request->session()->pull('url.intended');
            $intendedPath = is_string($intended) ? parse_url($intended, PHP_URL_PATH) : null;

            if (is_string($intended) && is_string($intendedPath) && str_starts_with($intendedPath, '/admin')) {
                return redirect()->to($intended);
            }

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the admin signup form.
     */
    public function showSignupForm(): Response
    {
        return Inertia::render('admin/Auth/Signup');
    }

    /**
     * Handle admin logout request.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        // Only regenerate CSRF token - do not invalidate() to avoid logging out web users
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
