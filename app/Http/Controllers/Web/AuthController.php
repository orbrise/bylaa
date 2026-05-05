<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminCustomerServices;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Redirect to Google OAuth.
     */
    public function redirectToGoogle()
    {
        if (! config('services.google.client_id')) {
            return redirect()->to(web_route('home'))->with('error', 'Google login is not configured.');
        }

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback: login or register user.
     */
    public function handleGoogleCallback()
    {
        if (! config('services.google.client_id')) {
            return redirect()->to(web_route('home'))->with('error', 'Google login is not configured.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->to(web_route('home'))->with('error', 'Failed to sign in with Google.');
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();
        $name = $googleUser->getName() ?: $googleUser->getNickname() ?: explode('@', $email)[0];

        $user = User::where('google_id', $googleId)->first();

        if ($user) {
            Auth::login($user, true);

            return redirect()->intended(web_route('home'));
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->update(['google_id' => $googleId]);
            Auth::login($user, true);

            return redirect()->intended(web_route('home'));
        }

        $baseUsername = Str::slug(Str::lower(Str::before($email, '@')));
        $username = $baseUsername;
        $attempts = 0;
        while (User::where('username', $username)->exists() && $attempts < 10) {
            $username = $baseUsername.'-'.Str::random(4);
            $attempts++;
        }
        if (User::where('username', $username)->exists()) {
            $username = $baseUsername.'-'.Str::random(8);
        }

        $user = User::create([
            'name' => $name,
            'email' => $email,
            'email_verified_at' => now(),
            'google_id' => $googleId,
            'password' => Hash::make(Str::random(32)),
            'username' => $username,
        ]);

        $walletService = app(AdminCustomerServices::class);
        $walletService->createWallet($user->id);

        Auth::login($user, true);

        return redirect()->intended(web_route('home'));
    }
}
