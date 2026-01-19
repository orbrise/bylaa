<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Services\AdService;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class MyAccountController extends Controller
{
    public function __construct(
        protected AdService $adService
    ) {}

    /**
     * Display the my account page.
     */
    public function myAccount(): Response
    {
        return Inertia::render('web/MyAccount');
    }

    /**
     * Display the my ads page.
     */
    public function myAds(): Response
    {
        $user = Auth::user();
        
        $ads = $this->adService->loadAdsWithRelations([
            'user_id' => $user->id,
        ]);

        // Get simple packages for premium features banner
        $simplePackages = Package::simple()
            ->active()
            ->recommended()
            ->with(['options'])
            ->orderBy('sort_order', 'desc')
            ->orderBy('title')
            ->limit(4)
            ->get()
            ->map(function ($package) {
                return [
                    'id' => $package->id,
                    'title' => $package->title,
                    'icon' => $package->icon,
                    'slug' => $package->slug,
                    'ribbon_color' => $package->ribbon_color,
                ];
            });

        return Inertia::render('web/MyAds', [
            'ads' => $this->adService->formatAds($ads),
            'pagination' => $this->adService->formatPagination($ads),
            'simplePackages' => $simplePackages,
        ]);
    }

    /**
     * Display the upgrade account page.
     */
    public function upgradeAccount(): Response
    {
        return Inertia::render('web/UpgradeAccount');
    }

    /**
     * Display the notification centre page.
     */
    public function notificationCentre(): Response
    {
        return Inertia::render('web/NotificationCentre');
    }

    /**
     * Display the messages page.
     */
    public function messages(): Response
    {
        return Inertia::render('web/Messages');
    }

    /**
     * Display the my wallet page.
     */
    public function myWallet(): Response
    {
        return Inertia::render('web/MyWallet');
    }

    /**
     * Display the my reviews page.
     */
    public function myReviews(): Response
    {
        return Inertia::render('web/MyReviews');
    }

    /**
     * Display the settings page.
     */
    public function settings(): Response
    {
        return Inertia::render('web/Settings');
    }
}

