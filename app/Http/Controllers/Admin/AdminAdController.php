<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Services\AdminAdService;
use App\Services\UserNotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminAdController extends Controller
{
    public function __construct(
        protected AdminAdService $adminAdService,
        protected UserNotificationService $userNotificationService
    ) {}

    /**
     * Display a listing of ads.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('admin/Ads/Index', [
            'ads' => $this->adminAdService->loadAdsForListing($request),
            'categories' => $this->adminAdService->getCategoriesForFilters(),
            'filters' => $request->only(['search', 'status', 'category_id']),
        ]);
    }

    /**
     * Show the form for creating a new ad.
     */
    public function create(): Response
    {
        return Inertia::render('admin/Ads/Create', [
            'categories' => $this->adminAdService->getCategoriesForForm(),
            'users' => $this->adminAdService->getUsersForForm(),
        ]);
    }

    /**
     * Store a newly created ad.
     */
    public function store(Request $request)
    {
        $data = $this->adminAdService->prepareAdData($request);
        $ad = $this->adminAdService->createAd($data);

        // Handle custom fields if provided
        if ($request->has('custom_fields')) {
            $this->adminAdService->syncCustomFields($ad, $request->input('custom_fields', []));
        }

        return redirect()->route('admin.ads.show', $ad)
            ->with('success', 'Ad created successfully.');
    }

    /**
     * Display the specified ad.
     */
    public function show(Ad $ad): Response
    {
        return Inertia::render('admin/Ads/Show', [
            'ad' => $this->adminAdService->loadAdForShow($ad),
        ]);
    }

    /**
     * Show the form for editing the specified ad.
     */
    public function edit(Ad $ad): Response
    {
        return Inertia::render('admin/Ads/Edit', [
            'ad' => $this->adminAdService->loadAdForEdit($ad),
            'categories' => $this->adminAdService->getCategoriesForForm(),
            'users' => $this->adminAdService->getUsersForForm(),
        ]);
    }

    /**
     * Update the specified ad.
     */
    public function update(Request $request, Ad $ad)
    {
        $oldStatus = (string) $ad->status;
        $data = $this->adminAdService->prepareAdData($request, $ad);
        $this->adminAdService->updateAd($ad, $data);

        // Handle custom fields if provided
        if ($request->has('custom_fields')) {
            $this->adminAdService->syncCustomFields($ad, $request->input('custom_fields', []));
        }

        $newStatus = (string) ($data['status'] ?? $ad->status);
        if ($oldStatus !== 'active' && $newStatus === 'active' && $ad->user) {
            $ad->refresh();
            $ad->load(['category', 'state', 'country', 'images']);
            $this->userNotificationService->sendAdActivated($ad->user, (string) ($ad->title ?? 'Your ad'), $ad);
        }

        return redirect()->route('admin.ads.show', $ad)
            ->with('success', 'Ad updated successfully.');
    }

    /**
     * Remove the specified ad.
     */
    public function destroy(Ad $ad)
    {
        $this->adminAdService->deleteAd($ad);

        return redirect()->route('admin.ads.index')
            ->with('success', 'Ad deleted successfully.');
    }
}
