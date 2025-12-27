<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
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

        return Inertia::render('web/MyAds', [
            'ads' => $this->adService->formatAds($ads),
            'pagination' => $this->adService->formatPagination($ads),
        ]);
    }
}

