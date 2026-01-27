<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use App\Services\AdminCustomerServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdminCustomerController extends Controller
{
    public function __construct(
        protected AdminCustomerServices $customerService
    ) {}

    /**
     * Display a listing of customers (website users).
     */
    public function index(Request $request): Response
    {
        $customers = User::query()
            ->withCount('ads')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Customers/Index', [
            'customers' => $customers,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Display the specified customer.
     */
    public function show(User $customer): Response
    {
        $customer->loadCount('ads');
        $customer->load(['userSubscriptions.subscription', 'activeSubscription.subscription']);
        
        $ads = $customer->ads()
            ->with('category')
            ->latest()
            ->paginate(10);

        $subscriptions = Subscription::where('status', 'active')
            ->orderBy('price')
            ->get(['id', 'title', 'price', 'duration_type', 'duration_value']);

        return Inertia::render('admin/Customers/Show', [
            'customer' => $customer,
            'ads' => $ads,
            'subscriptions' => $subscriptions,
        ]);
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(User $customer): Response
    {
        $customer->load(['activeSubscription.subscription']);
        
        $subscriptions = Subscription::where('status', 'active')
            ->orderBy('price')
            ->get(['id', 'title', 'price', 'duration_type', 'duration_value']);

        return Inertia::render('admin/Customers/Edit', [
            'customer' => $customer,
            'subscriptions' => $subscriptions,
        ]);
    }

    /**
     * Update the specified customer's subscription.
     */
    public function updateSubscription(Request $request, User $customer)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255', 'unique:users,email,' . $customer->id],
            'subscription_id' => ['required', 'exists:subscriptions,id'],
        ]);

        try {
            // Update customer info if provided
            if (isset($validated['name'])) {
                $customer->name = $validated['name'];
            }
            if (isset($validated['email'])) {
                $customer->email = $validated['email'];
            }
            if (isset($validated['name']) || isset($validated['email'])) {
                $customer->save();
            }

            // Update subscription
            $subscription = Subscription::findOrFail($validated['subscription_id']);
            
            // Calculate start and end dates
            $startDate = now();
            $endDate = null;
            
            if ($subscription->duration_value > 0 && $subscription->duration_value < 999) {
                $endDate = match ($subscription->duration_type) {
                    'day' => $startDate->copy()->addDays($subscription->duration_value),
                    'week' => $startDate->copy()->addWeeks($subscription->duration_value),
                    'month' => $startDate->copy()->addMonths($subscription->duration_value),
                    'year' => $startDate->copy()->addYears($subscription->duration_value),
                    default => $startDate->copy()->addMonths($subscription->duration_value),
                };
            }

            // Deactivate existing active subscriptions
            $customer->userSubscriptions()
                ->where('status', 'active')
                ->update(['status' => 'cancelled', 'cancelled_at' => now()]);

            // Create new subscription
            $customer->userSubscriptions()->create([
                'subscription_id' => $subscription->id,
                'plan_name' => $subscription->title,
                'price' => $subscription->price,
                'status' => 'active',
                'payment_status' => 'paid',
                'auto_renew' => false,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);

            return redirect()->route('admin.customers.show', $customer)
                ->with('success', 'Customer and subscription updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

