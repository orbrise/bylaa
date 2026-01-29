<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Services\AdminCustomerServices;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class AdminSubscriptionController extends Controller
{
    public function __construct(
        protected AdminCustomerServices $subscriptionService
    ) {}

    /**
     * Display a listing of subscriptions.
     */
    public function index(Request $request): Response|RedirectResponse
    {
        try {
            $subscriptions = $this->subscriptionService->getAllSubscriptions(
                $request->only(['search', 'status', 'duration_type']),
                15
            );
            return Inertia::render('admin/Subscriptions/Index', [
                'subscriptions' => $subscriptions,
                'filters' => $request->only(['search', 'status', 'duration_type']),
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin subscriptions index failed: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')->withErrors(['subscriptions' => 'Failed to load subscriptions.']);
        }
    }

    /**
     * Show the form for creating a new subscription.
     */
    public function create(): Response|RedirectResponse
    {
        try {
            return Inertia::render('admin/Subscriptions/Create');
        } catch (\Throwable $e) {
            Log::error('Admin subscriptions create failed: ' . $e->getMessage());
            return redirect()->route('admin.subscriptions.index')->withErrors(['error' => 'Failed to load form.']);
        }
    }

    /**
     * Store a newly created subscription.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_type' => ['required', 'in:month,year,day,week'],
            'duration_value' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'features' => ['nullable', 'array'],
            'features.*.title' => ['required', 'string', 'max:255'],
            'features.*.fav_ico' => ['nullable', 'string'],
            'features.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        try {
            $subscription = $this->subscriptionService->createSubscription(
                $validated,
                $validated['features'] ?? []
            );

            return redirect()->route('admin.subscriptions.show', $subscription)
                ->with('success', 'Subscription created successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin subscription store failed: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified subscription.
     */
    public function show(Subscription $subscription): Response|RedirectResponse
    {
        try {
            $subscription = $this->subscriptionService->getSubscriptionWithFeatures($subscription->id);
            return Inertia::render('admin/Subscriptions/Show', ['subscription' => $subscription]);
        } catch (\Throwable $e) {
            Log::error('Admin subscription show failed: ' . $e->getMessage(), ['id' => $subscription->id]);
            return redirect()->route('admin.subscriptions.index')->withErrors(['error' => 'Failed to load subscription.']);
        }
    }

    /**
     * Show the form for editing the specified subscription.
     */
    public function edit(Subscription $subscription): Response|RedirectResponse
    {
        try {
            $subscription = $this->subscriptionService->getSubscriptionWithFeatures($subscription->id);
            return Inertia::render('admin/Subscriptions/Edit', ['subscription' => $subscription]);
        } catch (\Throwable $e) {
            Log::error('Admin subscription edit failed: ' . $e->getMessage(), ['id' => $subscription->id]);
            return redirect()->route('admin.subscriptions.index')->withErrors(['error' => 'Failed to load subscription.']);
        }
    }

    /**
     * Update the specified subscription.
     */
    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_type' => ['required', 'in:month,year,day,week'],
            'duration_value' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'features' => ['nullable', 'array'],
            'features.*.title' => ['required', 'string', 'max:255'],
            'features.*.fav_ico' => ['nullable', 'string'],
            'features.*.sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        try {
            $subscription = $this->subscriptionService->updateSubscription(
                $subscription->id,
                $validated,
                $validated['features'] ?? []
            );

            return redirect()->route('admin.subscriptions.show', $subscription)
                ->with('success', 'Subscription updated successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin subscription update failed: ' . $e->getMessage(), ['id' => $subscription->id]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified subscription.
     */
    public function destroy(Subscription $subscription): RedirectResponse
    {
        try {
            $this->subscriptionService->deleteSubscription($subscription->id);
            return redirect()->route('admin.subscriptions.index')->with('success', 'Subscription deleted successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin subscription destroy failed: ' . $e->getMessage(), ['id' => $subscription->id]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Toggle subscription status.
     */
    public function toggleStatus(Subscription $subscription): RedirectResponse
    {
        try {
            $this->subscriptionService->toggleStatus($subscription->id);
            return back()->with('success', 'Subscription status updated successfully.');
        } catch (\Throwable $e) {
            Log::warning('Admin subscription toggle status failed: ' . $e->getMessage(), ['id' => $subscription->id]);
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
