<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SearchAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchAlertController extends Controller
{
    /**
     * Store a new search alert for the authenticated user.
     * Requires at least one of category_slug or location_slug.
     * Instant frequency is only allowed for premium (active subscription) users.
     */
    public function store(Request $request): RedirectResponse|Response
    {
        $user = $request->user();
        if (! $user) {
            return redirect()->route('login')
                ->with('error', 'Please log in to save search alerts.');
        }
        $user->load('activeSubscription');

        $validated = $request->validate([
            'category_slug' => ['nullable', 'string', 'max:255'],
            'location_slug' => ['nullable', 'string', 'max:255'],
            'email_enabled' => ['boolean'],
            'push_enabled' => ['boolean'],
            'frequency' => ['required', 'string', 'in:daily,weekly,instant'],
        ]);

        if (empty($validated['category_slug']) && empty($validated['location_slug'])) {
            return back()->with('error', 'Please select a category or location for your alert.');
        }

        $isPremium = $user->activeSubscription !== null && $user->activeSubscription->isActive();
        if (($validated['frequency'] ?? '') === 'instant' && ! $isPremium) {
            return back()->with('error', 'Instant alerts are available for premium subscribers only.');
        }

        $alert = SearchAlert::updateOrCreate(
            [
                'user_id' => $user->id,
                'category_slug' => $validated['category_slug'] ?? null,
                'location_slug' => $validated['location_slug'] ?? null,
            ],
            [
                'email_enabled' => $validated['email_enabled'] ?? true,
                'push_enabled' => $validated['push_enabled'] ?? false,
                'frequency' => $validated['frequency'],
            ]
        );

        $wasCreated = $alert->wasRecentlyCreated;

        return back()
            ->with('success', $wasCreated ? 'Search alert saved.' : 'Search alert updated.')
            ->with('search_alert_action', $wasCreated ? 'created' : 'updated');
    }
}
