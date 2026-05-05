<?php

namespace App\Http\Controllers\Web;

use App\Helpers\MediaSettingsHelper;
use App\Helpers\ProfileCompletionHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WalletTransferRequest;
use App\Services\AccountService;
use App\Services\AdService;
use App\Services\CustomerService;
use App\Services\PackageService;
use App\Services\UserNotificationService;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class MyAccountController extends Controller
{
    public function __construct(
        protected AccountService $accountService,
        protected AdService $adService,
        protected PackageService $packageService,
        protected CustomerService $customerService,
        protected UserNotificationService $userNotificationService,
        protected \App\Services\WalletService $walletService,
        protected \App\Services\ContentService $contentService,
        protected WishlistService $wishlistService
    ) {}

    /**
     * Display the my account page.
     * Sidebar counts (ads, wallet, messages, followers, favorites) come from AccountService via HandleInertiaRequests.
     */
    public function myAccount(): Response
    {
        try {
            $user = Auth::user();
            $counts = $user ? $this->accountService->getSidebarCounts($user) : null;
            $purchasesCount = $this->accountService->getMyPurchasesCount($user);
            $slug = current_page_slug();
            $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

            return Inertia::render('web/accounts/MyAccount', [
                'adsCount' => $counts['ads_count'] ?? 0,
                'walletBalance' => $counts['wallet_balance'] ?? 0.0,
                'walletCurrency' => $counts['wallet_currency'] ?? default_currency(),
                'messagesCount' => $counts['messages_count'] ?? 0,
                'followersCount' => $counts['followers_count'] ?? 0,
                'purchasesCount' => $purchasesCount,
                'pageContent' => $pageContent,
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading my account page: '.$e->getMessage());
            $pageContent = $this->contentService->getPagesContentbySlug('my-account');

            return Inertia::render('web/accounts/MyAccount', [
                'adsCount' => 0,
                'walletBalance' => 0.0,
                'walletCurrency' => default_currency(),
                'messagesCount' => 0,
                'followersCount' => 0,
                'purchasesCount' => 0,
                'pageContent' => $pageContent,
            ]);
        }
    }

    public function myPurchase(): Response
    {
        try {
            $user = Auth::user();
            $counts = $user ? $this->accountService->getSidebarCounts($user) : null;
            $purchases = $this->accountService->getMyPurchases($user);
            $slug = current_page_slug();
            $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

            return Inertia::render('web/accounts/MyPurchase', [
                'adsCount' => $counts['ads_count'] ?? 0,
                'walletBalance' => $counts['wallet_balance'] ?? 0.0,
                'walletCurrency' => $counts['wallet_currency'] ?? default_currency(),
                'purchases' => $purchases,
                'defaultCurrency' => \App\Helpers\SettingsHelper::getDefaultCurrency(),
                'pageContent' => $pageContent,
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading my account page: '.$e->getMessage());
            $pageContent = $this->contentService->getPagesContentbySlug('my-account');

            return Inertia::render('web/accounts/MyPurchase', [
                'adsCount' => 0,
                'walletBalance' => 0.0,
                'walletCurrency' => default_currency(),
                'purchases' => [
                    'data' => [],
                    'links' => [],
                    'current_page' => 1,
                    'last_page' => 1,
                    'from' => null,
                    'to' => null,
                    'total' => 0,
                    'per_page' => 10,
                ],
                'defaultCurrency' => \App\Helpers\SettingsHelper::getDefaultCurrency(),
                'pageContent' => $pageContent,
            ]);
        }
    }

    /**
     * Display the my menu page.
     */
    public function myMenu(): Response
    {
        return Inertia::render('web/accounts/Profile');
    }

    /**
     * Display the my ads page.
     */
    public function myAds(): Response
    {
        try {
            $user = Auth::user();

            // Load ads with packages for MyAds page
            $ads = $this->adService->loadAdsWithRelations([
                'user_id' => $user->id,
            ], 20, true); // loadPackages = true

            $slug = current_page_slug();
            $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

            return Inertia::render('web/accounts/MyAds', [
                'ads' => $this->adService->formatAds($ads, false, true), // loadPackages = true
                'pagination' => $this->adService->formatPagination($ads),
                'simplePackages' => $this->packageService->getSimplePackagesForBanner()->toArray(),
                'prerequisiteNonSpotlightPackageIds' => $this->packageService->getPrerequisiteNonSpotlightSimplePackageIds(),
                'pageContent' => $pageContent,
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading my ads page: '.$e->getMessage());
            $pageContent = $this->contentService->getPagesContentbySlug('my-ads');

            return Inertia::render('web/accounts/MyAds', [
                'ads' => [],
                'pagination' => null,
                'simplePackages' => [],
                'prerequisiteNonSpotlightPackageIds' => [],
                'pageContent' => $pageContent,
            ]);
        }
    }

    /**
     * Display the upgrade account page.
     */
    public function upgradeAccount(): Response
    {
        try {
            $freeSubscription = \App\Models\Subscription::where('title', 'Free Account')
                ->with('features')
                ->first();

            $premiumSubscriptions = \App\Models\Subscription::where('title', 'like', 'Premium%')
                ->where('status', 'active')
                ->with('features')
                ->orderBy('duration_value')
                ->get();

            // Get user's current subscription if exists
            $user = Auth::user();
            $currentSubscription = null;
            if ($user) {
                $currentSubscription = $user->activeSubscription;
            }

            return Inertia::render('web/UpgradeAccount', [
                'freeSubscription' => $freeSubscription,
                'premiumSubscriptions' => $premiumSubscriptions,
                'currentSubscription' => $currentSubscription,
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading upgrade account page: '.$e->getMessage());

            return Inertia::render('web/UpgradeAccount', [
                'freeSubscription' => null,
                'premiumSubscriptions' => [],
                'currentSubscription' => null,
            ]);
        }
    }

    /**
     * Display the notification centre page (settings + list of user notifications).
     * Returns JsonResponse for load-more (format=json), Inertia Response otherwise.
     */
    public function notificationCentre(Request $request): Response|JsonResponse
    {
        $slug = current_page_slug();
        $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;
        $user = Auth::user();
        $notificationsPaginator = null;
        $notificationSettings = null;
        if ($user instanceof User) {
            $query = $user->notifications()->orderBy('created_at', 'desc');
            if (\Illuminate\Support\Facades\Schema::hasColumn('notifications', 'deleted_at')) {
                $query->whereNull('deleted_at');
            }
            $perPage = (int) $request->get('per_page', 6);
            $perPage = max(1, min(50, $perPage));
            $paginator = $query->paginate($perPage)->withQueryString();
            $notificationsPaginator = $paginator->through(fn ($n) => [
                'id' => $n->id,
                'type' => $n->type,
                'data' => $n->data,
                'read_at' => $n->read_at?->toIso8601String() ?? null,
                'created_at' => $n->created_at->toIso8601String(),
            ])->toArray();
            if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'notification_settings')) {
                $notificationSettings = $user->getNotificationSettings();
            }
        }
        if ($notificationSettings === null) {
            $notificationSettings = User::defaultNotificationSettings();
        }
        $wantsList = $request->wantsJson() && (in_array($request->get('format'), ['json', 'list'], true) || $request->get('only') === 'list');
        if ($wantsList) {
            return response()->json(['notificationsPaginator' => $notificationsPaginator]);
        }
        try {
            return Inertia::render('web/accounts/MyNotificationCentre', [
                'pageContent' => $pageContent,
                'notificationsPaginator' => $notificationsPaginator,
                'notificationSettings' => $notificationSettings,
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading notification centre page: '.$e->getMessage());

            return Inertia::render('web/accounts/MyNotificationCentre', [
                'pageContent' => $pageContent,
                'notificationsPaginator' => null,
                'notificationSettings' => User::defaultNotificationSettings(),
            ]);
        }
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            return redirect()->to(web_route('my-account.notifications'));
        }
        $query = $user->notifications()->whereNull('read_at');
        if (\Illuminate\Support\Facades\Schema::hasColumn('notifications', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }
        $query->update(['read_at' => now()]);

        return redirect()->back()->with('success', __('All notifications marked as read'));
    }

    /**
     * Mark a notification as read.
     */
    public function markNotificationRead(Request $request, string $id): RedirectResponse
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            return redirect()->to(web_route('my-account.notifications'));
        }
        $query = $user->notifications()->where('id', $id);
        if (\Illuminate\Support\Facades\Schema::hasColumn('notifications', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }
        $query->update(['read_at' => now()]);

        return redirect()->back()->with('success', __('Marked as read'));
    }

    /**
     * Soft-delete a notification.
     */
    public function deleteNotification(Request $request, string $id): RedirectResponse
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            return redirect()->to(web_route('my-account.notifications'));
        }
        $query = DB::table('notifications')
            ->where('id', $id)
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $user->id);
        if (\Illuminate\Support\Facades\Schema::hasColumn('notifications', 'deleted_at')) {
            $query->whereNull('deleted_at');
            $updated = $query->update(['deleted_at' => now()]);
        } else {
            $updated = $query->delete();
        }
        if ($updated) {
            return redirect()->back()->with('success', __('Notification removed'));
        }

        return redirect()->back()->with('error', __('Notification not found'));
    }

    /**
     * Save user notification preferences (push/email per category).
     */
    public function updateNotificationSettings(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if (! $user instanceof User || ! \Illuminate\Support\Facades\Schema::hasColumn('users', 'notification_settings')) {
            return redirect()->back()->with('error', __('Settings could not be saved'));
        }
        $defaults = User::defaultNotificationSettings();
        $input = $request->input('settings', []);
        $settings = [];
        foreach ($defaults as $category => $channels) {
            $settings[$category] = [
                'push' => filter_var($input[$category]['push'] ?? $channels['push'], FILTER_VALIDATE_BOOLEAN),
                'email' => filter_var($input[$category]['email'] ?? $channels['email'], FILTER_VALIDATE_BOOLEAN),
            ];
        }
        $user->notification_settings = $settings;
        $user->save();

        return redirect()->back()->with('success', __('Notification settings saved'));
    }

    /**
     * Display the messages page.
     */
    public function messages(): Response
    {
        try {
            return Inertia::render('web/accounts/MyChat');
        } catch (\Exception $e) {
            Log::error('Error loading messages page: '.$e->getMessage());

            return Inertia::render('web/accounts/MyChat');
        }
    }

    /**
     * Display the wallet page.
     */
    public function walletIndex(Request $request): Response
    {
        $user = $request->user();
        $wallet = $user->wallet;
        if (! $wallet) {
            $wallet = $this->walletService->createWallet($user->id);
        }
        $transactions = null;
        if ($request->has('tab') && $request->tab === 'history') {
            $perPage = $request->query('per_page', 15);
            $transactions = $this->walletService->getTransactions($wallet->id, (int) $perPage);
        }
        $slug = current_page_slug();
        $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

        return Inertia::render('web/accounts/MyWallet', [
            'wallet' => $wallet->load('user'),
            'transactions' => $transactions,
            'defaultCurrency' => default_currency(),
            'pageContent' => $pageContent,
        ]);
    }

    /**
     * Create a wallet topup request.
     */
    public function walletCreateTopupRequest(Request $request)
    {
        $user = $request->user();
        $wallet = $user->wallet;
        if (! $wallet) {
            $wallet = $this->walletService->createWallet($user->id);
        }
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'in:whatsapp,card'],
            'reference_text' => ['nullable', 'string', 'max:500'],
        ]);
        try {
            $transferRequest = WalletTransferRequest::create([
                'wallet_id' => $wallet->id,
                'type' => WalletTransferRequest::TYPE_TOPUP,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_text' => $validated['reference_text'] ?? null,
                'status' => WalletTransferRequest::STATUS_PENDING,
            ]);
            if ($validated['payment_method'] === 'whatsapp') {
                $whatsappNumber = \App\Helpers\SettingsHelper::get('whatsapp_number', '1234567890');
                $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
                $message = urlencode("I want to top up {$validated['amount']} in my account {$user->email}");
                $whatsappUrl = "https://wa.me/{$whatsappNumber}?text={$message}";

                return response()->json([
                    'success' => true,
                    'message' => 'Topup request created. Redirecting to WhatsApp...',
                    'request' => $transferRequest,
                    'redirect_url' => $whatsappUrl,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Topup request submitted successfully. Payment method will be added later.',
                'request' => $transferRequest,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit topup request: '.$e->getMessage(),
            ], 422);
        }
    }

    /**
     * Get wallet transaction history.
     */
    public function walletGetTransactions(Request $request)
    {
        $user = $request->user();
        $wallet = $user->wallet;
        if (! $wallet) {
            return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);
        }
        $perPage = $request->query('per_page', 15);
        $transactions = $this->walletService->getTransactions($wallet->id, (int) $perPage);

        return response()->json(['success' => true, 'transactions' => $transactions]);
    }

    /**
     * Get wallet topup requests.
     */
    public function walletGetTopupRequests(Request $request)
    {
        $user = $request->user();
        $wallet = $user->wallet;
        if (! $wallet) {
            return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);
        }
        $perPage = $request->query('per_page', 15);
        $topupRequests = WalletTransferRequest::where('wallet_id', $wallet->id)
            ->orderBy('created_at', 'desc')
            ->paginate((int) $perPage);

        return response()->json(['success' => true, 'requests' => $topupRequests]);
    }

    /**
     * Display the user's favorite ads page.
     */
    public function favorites(): Response
    {
        $user = Auth::user();
        $ads = $this->wishlistService->getWishlistedAds($user->id);
        $formattedAds = $this->adService->formatAds($ads);
        $formattedAds = array_map(function ($ad) {
            $ad['is_wishlisted'] = true;

            return $ad;
        }, $formattedAds);

        return Inertia::render('web/accounts/MyFavoriteAds', [
            'ads' => $formattedAds,
            'pagination' => $this->adService->formatPagination($ads),
        ]);
    }

    /**
     * Display the following / followers page.
     */
    public function followPage(): Response
    {
        $user = Auth::user();
        $following = $user->following()
            ->withCount('followers')
            ->orderBy('user_follows.created_at', 'desc')
            ->get()
            ->map(fn (User $u) => [
                'id' => (string) $u->id,
                'name' => $u->name,
                'profile_image' => $u->profile_image,
                'profile_image_url' => $u->profile_image_url,
                'followers_count' => $u->followers_count,
                'registered_at' => $u->created_at?->format('d/m/y'),
            ]);
        $followers = $user->followers()
            ->withCount('followers')
            ->orderBy('user_follows.created_at', 'desc')
            ->get()
            ->map(fn (User $u) => [
                'id' => (string) $u->id,
                'name' => $u->name,
                'profile_image' => $u->profile_image,
                'profile_image_url' => $u->profile_image_url,
                'followers_count' => $u->followers_count,
                'registered_at' => $u->created_at?->format('d/m/y'),
            ]);
        $slug = current_page_slug();
        $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

        return Inertia::render('web/accounts/MyFollow', [
            'following' => $following,
            'followers' => $followers,
            'pageContent' => $pageContent,
        ]);
    }

    /**
     * Display the my reviews page.
     */
    public function myReviews(): Response
    {
        $slug = current_page_slug();
        $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;
        try {
            return Inertia::render('web/accounts/MyReviews', [
                'pageContent' => $pageContent,
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading my reviews page: '.$e->getMessage());

            return Inertia::render('web/accounts/MyReviews', [
                'pageContent' => $pageContent,
            ]);
        }
    }

    /**
     * Display the settings page.
     */
    public function settings(): Response
    {
        try {
            $user = Auth::user();
            // Load address relationship for profile completion calculation
            $user->load('address');

            $address = $this->customerService->getAddress();

            $categories = $this->customerService->getMainCategories();
            $selectedCategories = $this->customerService->getUserProfileCategories();
            $countries = $this->customerService->getCountries();
            $defaultCountry = $this->customerService->getDefaultCountry();

            // Calculate profile completion
            $profileCompletion = ProfileCompletionHelper::calculate($user);

            $slug = current_page_slug();
            $pageContent = $slug ? $this->contentService->getPagesContentbySlug($slug) : null;

            return Inertia::render('web/accounts/MySettings', [
                'profileCompletion' => $profileCompletion,
                'pageContent' => $pageContent,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'username' => $user->username,
                    'form_of_address' => $user->form_of_address,
                    'birthday' => $user->birthday,
                    'company_name' => $user->company_name,
                    'profile_image' => $user->profile_image_url,
                    'about' => $user->about,
                    'imprint' => $user->imprint,
                    'display_european_dispute' => $user->display_european_dispute,
                    'share_favorites' => $user->share_favorites,
                    'two_factor_enabled' => $this->customerService->isTwoFactorEnabled(),
                ],
                'address' => $address ? [
                    'street' => $address->street,
                    'postcode' => $address->postcode,
                    'city' => $address->city,
                    'website' => $address->website,
                    'country_id' => $address->country_id,
                    'state_id' => $address->state_id,
                    'phone_number' => $address->phone_number,
                    'latitude' => $address->latitude,
                    'longitude' => $address->longitude,
                ] : null,
                'categories' => $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                    ];
                })->toArray(),
                'selectedCategories' => $selectedCategories,
                'countries' => $countries->map(function ($country) {
                    return [
                        'id' => $country->id,
                        'name' => $country->name,
                        'iso_code' => $country->iso_code,
                        'slug' => $country->slug,
                    ];
                })->toArray(),
                'defaultCountryId' => $defaultCountry ? $defaultCountry->id : null,
                'googlePlaceApiKey' => config('services.google.place_api_key'),
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading settings page: '.$e->getMessage());
            try {
                $user = Auth::user();
                $address = $this->customerService->getAddress();
                $countries = $this->customerService->getCountries();
                $defaultCountry = $this->customerService->getDefaultCountry();

                return Inertia::render('web/accounts/MySettings', [
                    'profileCompletion' => ['percentage' => 0, 'missing' => []],
                    'user' => $user ? [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'username' => $user->username,
                        'form_of_address' => $user->form_of_address,
                        'birthday' => $user->birthday,
                        'company_name' => $user->company_name,
                        'profile_image' => $user->profile_image_url,
                        'about' => $user->about,
                        'imprint' => $user->imprint,
                        'display_european_dispute' => $user->display_european_dispute,
                        'share_favorites' => $user->share_favorites,
                        'two_factor_enabled' => $this->customerService->isTwoFactorEnabled(),
                    ] : null,
                    'address' => $address ? [
                        'street' => $address->street,
                        'postcode' => $address->postcode,
                        'city' => $address->city,
                        'website' => $address->website,
                        'country_id' => $address->country_id,
                        'state_id' => $address->state_id,
                        'phone_number' => $address->phone_number,
                        'latitude' => $address->latitude ?? null,
                        'longitude' => $address->longitude ?? null,
                    ] : null,
                    'categories' => [],
                    'selectedCategories' => [],
                    'countries' => $countries->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'iso_code' => $c->iso_code, 'slug' => $c->slug])->toArray(),
                    'defaultCountryId' => $defaultCountry?->id,
                    'googlePlaceApiKey' => config('services.google.place_api_key'),
                ]);
            } catch (\Throwable $fallback) {
                Log::error('Error in settings fallback: '.$fallback->getMessage());

                return Inertia::render('web/accounts/MySettings', [
                    'profileCompletion' => ['percentage' => 0, 'missing' => []],
                    'pageContent' => null,
                    'user' => null,
                    'address' => null,
                    'categories' => [],
                    'selectedCategories' => [],
                    'countries' => [],
                    'defaultCountryId' => null,
                    'googlePlaceApiKey' => config('services.google.place_api_key'),
                ]);
            }
        }
    }

    /**
     * Update account information
     */
    public function updateAccount(Request $request)
    {
        try {
            $validated = $request->validate([
                'form_of_address' => 'nullable|in:Mr,Mrs,Ms',
                'first_name' => 'nullable|string|max:255',
                'last_name' => 'nullable|string|max:255',
                'birthday' => 'nullable|date|before_or_equal:'.now()->subYears(16)->toDateString(),
                'company_name' => 'nullable|string|max:255',
            ]);

            $user = $this->customerService->updateAccount($validated);
            $this->userNotificationService->sendAccountChanged(
                $user,
                'Account information updated',
                'Your account information was updated successfully.'
            );

            return back()->with('success', 'Account information updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating account: '.$e->getMessage());

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        try {
            $validated = $request->validate([
                'current_password' => 'required|string',
                'new_password' => 'required|string|min:8|confirmed',
            ]);

            $this->customerService->updatePassword(
                $validated['current_password'],
                $validated['new_password']
            );
            $user = Auth::user();
            if ($user instanceof User) {
                $this->userNotificationService->sendAccountChanged(
                    $user,
                    'Password changed',
                    'Your account password was changed successfully.'
                );
            }

            return back()->with('success', 'Password updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating password: '.$e->getMessage());

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update profile information
     */
    public function updateProfile(Request $request)
    {
        try {
            $validated = $request->validate([
                'about' => 'nullable|string|max:250',
                'imprint' => 'nullable|string',
                'display_european_dispute' => 'nullable|boolean',
                'share_favorites' => 'nullable|boolean',
            ]);

            $this->customerService->updateProfile($validated);
            $user = Auth::user();
            if ($user instanceof User) {
                $this->userNotificationService->sendAccountChanged(
                    $user,
                    'Profile updated',
                    'Your profile details were updated successfully.'
                );
            }

            return back()->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating profile: '.$e->getMessage());

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Upload profile image
     */
    public function uploadProfileImage(Request $request)
    {
        try {
            $validated = $request->validate([
                // Keep this as generic file validation; CustomerService enforces extension + MIME rules
                // so HEIC/HEIF uploads work when enabled in admin image settings.
                'profile_image' => 'required|file|max:'.MediaSettingsHelper::getMaxSizeKb('profiles'),
            ]);

            $result = $this->customerService->uploadProfileImage($request->file('profile_image'));

            $user = Auth::user()->fresh();

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $result['warning'] ? 'Profile image uploaded with warning.' : 'Profile image uploaded successfully.',
                    'profile_image' => $user->profile_image_url,
                    'warning' => $result['warning'],
                    'final_kb' => $result['final_kb'] ?? null,
                    'target_kb' => $result['target_kb'] ?? null,
                ]);
            }

            return back()->with('success', 'Profile image uploaded successfully.');
        } catch (\Exception $e) {
            Log::error('Error uploading profile image: '.$e->getMessage());

            // Return JSON error for axios requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                    'error' => $e->getMessage(),
                ], 422);
            }

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Save address
     */
    public function saveAddress(Request $request)
    {
        try {
            $validated = $request->validate([
                'street' => 'nullable|string|max:255',
                'postcode' => 'nullable|string|max:20',
                'city' => 'nullable|string|max:255',
                'website' => 'nullable|url|max:255',
                'country_id' => 'nullable|integer|exists:countries,id',
                'state_id' => 'nullable|integer|exists:states,id',
                'phone_number' => 'nullable|string|max:20',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
            ]);

            $this->customerService->saveAddress([
                ...$validated,
                'country_id' => isset($validated['country_id']) ? (int) $validated['country_id'] : null,
                'state_id' => isset($validated['state_id']) ? (int) $validated['state_id'] : null,
            ]);
            $user = Auth::user();
            if ($user instanceof User) {
                $this->userNotificationService->sendAccountChanged(
                    $user,
                    'Address updated',
                    'Your account address was updated successfully.'
                );
            }

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Address saved successfully.',
                ], 200);
            }

            return back()->with('success', 'Address saved successfully.');
        } catch (\Exception $e) {
            Log::error('Error saving address: '.$e->getMessage());
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Delete account
     */
    public function deleteAccount(Request $request)
    {
        try {
            $validated = $request->validate([
                'password' => 'required|string',
            ]);

            $this->customerService->deleteAccount($validated['password']);

            Auth::guard('web')->logout();
            // Only regenerate CSRF token - do not invalidate() to avoid logging out admin
            $request->session()->regenerateToken();

            // For AJAX requests, return JSON response instead of redirect
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Your account has been deleted.',
                    'redirect_url' => '/',
                ], 200);
            }

            return redirect('/')->with('success', 'Your account has been deleted.');
        } catch (\Exception $e) {
            Log::error('Error deleting account: '.$e->getMessage());

            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get categories for profile
     */
    public function getCategories()
    {
        try {
            $categories = $this->customerService->getMainCategories();
            $selectedCategories = $this->customerService->getUserProfileCategories();

            return response()->json([
                'categories' => $categories->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                    ];
                }),
                'selected_categories' => $selectedCategories,
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading categories: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Save profile categories
     */
    public function saveCategories(Request $request)
    {
        try {
            $validated = $request->validate([
                'category_ids' => 'nullable|array',
                'category_ids.*' => 'integer|exists:categories,id',
            ]);

            $this->customerService->saveProfileCategories($validated['category_ids'] ?? []);

            return response()->json([
                'success' => true,
                'message' => 'Profile categories updated successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error saving categories: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get states by country ID
     */
    public function getStates(Request $request)
    {
        try {
            $validated = $request->validate([
                'country_id' => 'required|integer|exists:countries,id',
            ]);

            $states = $this->customerService->getStatesByCountry($validated['country_id']);

            return response()->json([
                'states' => $states->map(function ($state) {
                    return [
                        'id' => $state->id,
                        'name' => $state->name,
                        'iso_code' => $state->iso_code,
                        'slug' => $state->slug,
                    ];
                }),
            ]);
        } catch (\Exception $e) {
            Log::error('Error loading states: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
