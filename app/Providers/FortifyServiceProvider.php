<?php

namespace App\Providers;

use App\Actions\Fortify\AuthenticatedLoginResponse;
use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\RegisteredUserResponse;
use App\Actions\Fortify\ResetUserPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Contracts\TwoFactorLoginResponse;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind custom login response to handle AJAX requests
        $this->app->singleton(
            \Laravel\Fortify\Contracts\LoginResponse::class,
            \App\Actions\Fortify\AuthenticatedLoginResponse::class
        );
        
        // Bind custom register response to redirect to settings
        $this->app->singleton(
            \Laravel\Fortify\Contracts\RegisterResponse::class,
            \App\Actions\Fortify\RegisteredUserResponse::class
        );

        $this->app->singleton(
            TwoFactorLoginResponse::class,
            \App\Actions\Fortify\RedirectingTwoFactorLoginResponse::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureActions();
        $this->configureViews();
        $this->configureRateLimiting();
    }

    /**
     * Configure Fortify actions.
     */
    private function configureActions(): void
    {
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::createUsersUsing(CreateNewUser::class);
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(function (Request $request) {
            $page = \App\Models\Page::where('slug', 'login')->first();
            $pageContent = $page ? $page->toPageContentArray() : null;
            return Inertia::render('web/LoginPage', [
                'canResetPassword' => Features::enabled(Features::resetPasswords()),
                'canRegister' => Features::enabled(Features::registration()),
                'status' => $request->session()->get('status'),
                'pageContent' => $pageContent,
            ]);
        });

        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
        ]));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('auth/VerifyEmail', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::registerView(fn () => Inertia::render('web/RegisterPage'));

        Fortify::twoFactorChallengeView(function (Request $request) {
            // If it's an AJAX request without Inertia headers, return JSON instead of rendering
            // This allows the frontend to handle 2FA in a modal instead of full page
            if ($request->wantsJson() && !$request->header('X-Inertia')) {
                return response()->json([
                    'two_factor' => true,
                    'two_factor_required' => true,
                    'message' => 'Two-factor authentication required',
                ], 200);
            }
            
            // Default: render Inertia page
            return Inertia::render('auth/TwoFactorChallenge');
        });

        Fortify::confirmPasswordView(fn () => Inertia::render('auth/ConfirmPassword'));
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());
            $maxAttempts = (int) (config('fortify.login_rate_limit') ?? 10);

            return Limit::perMinute($maxAttempts)->by($throttleKey);
        });
    }
}
