<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMagicLinkRequest;
use App\Models\MagicLinkToken;
use App\Models\User;
use App\Services\UserNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MagicLinkController extends Controller
{
    public function __construct(
        private readonly UserNotificationService $userNotifications,
    ) {}

    public function store(StoreMagicLinkRequest $request): JsonResponse
    {
        $identifier = (string) $request->validated()['email'];
        $user = User::firstByEmailOrUsername($identifier);

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => [__('Email or username not found.')],
            ]);
        }

        try {
            $this->createTokenAndSendEmail($user);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => __('We could not send the login link right now. Please try again shortly.'),
            ], 503);
        }

        return response()->json([
            'message' => __('We sent a login link to your email. Please check your inbox.'),
        ]);
    }

    public function show(Request $request, string $token): RedirectResponse
    {
        if (strlen($token) !== 64 || ! preg_match('/^[a-f0-9]{64}$/i', $token)) {
            return $this->invalidTokenRedirect();
        }

        $token = Str::lower($token);
        $hashed = hash('sha256', $token);

        $record = MagicLinkToken::query()
            ->where('token', $hashed)
            ->where('expires_at', '>', now())
            ->first();

        if (! $record) {
            return $this->invalidTokenRedirect();
        }

        $user = $record->user;
        if (! $user) {
            $record->delete();

            return $this->invalidTokenRedirect();
        }

        $record->delete();

        Auth::login($user, false);
        $request->session()->regenerate();

        return redirect()->intended((string) config('fortify.home', '/'));
    }

    private function createTokenAndSendEmail(User $user): void
    {
        $plainToken = bin2hex(random_bytes(32));
        $hashed = hash('sha256', $plainToken);
        $expires = now()->addMinutes((int) config('app.magic_link.expires', 1));

        DB::transaction(function () use ($user, $hashed, $expires): void {
            $user->magicLinkTokens()->delete();
            $user->magicLinkTokens()->create([
                'token' => $hashed,
                'expires_at' => $expires,
            ]);
        });

        $actionUrl = route('auth.magic-link.show', ['token' => $plainToken], true);
        $this->userNotifications->sendMagicLoginLink($user, $actionUrl);
    }

    private function invalidTokenRedirect(): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->with('error', 'This login link is invalid or has expired. Please request a new one.');
    }
}
