<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminSubscriptionController extends Controller
{
    /**
     * Display a listing of subscriptions.
     */
    public function index(Request $request): Response
    {
        $subscriptions = Subscription::query()
            ->with('user:id,name,email')
            ->when($request->search, function ($query, $search) {
                $query->where('plan_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->payment_status, function ($query, $paymentStatus) {
                $query->where('payment_status', $paymentStatus);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Subscriptions/Index', [
            'subscriptions' => $subscriptions,
            'filters' => $request->only(['search', 'status', 'payment_status']),
        ]);
    }

    /**
     * Show the form for creating a new subscription.
     */
    public function create(): Response
    {
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return Inertia::render('admin/Subscriptions/Create', [
            'users' => $users,
        ]);
    }

    /**
     * Store a newly created subscription.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'plan_name' => ['required', 'string', 'max:255'],
            'plan_type' => ['required', 'in:monthly,yearly,lifetime'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,cancelled,expired,pending,suspended'],
            'payment_status' => ['required', 'in:paid,pending,failed,refunded'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
            'auto_renew' => ['boolean'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
        ]);

        $subscription = Subscription::create($validated);

        return redirect()->route('admin.subscriptions.show', $subscription)
            ->with('success', 'Subscription created successfully.');
    }

    /**
     * Display the specified subscription.
     */
    public function show(Subscription $subscription): Response
    {
        $subscription->load('user');

        return Inertia::render('admin/Subscriptions/Show', [
            'subscription' => $subscription,
        ]);
    }

    /**
     * Show the form for editing the specified subscription.
     */
    public function edit(Subscription $subscription): Response
    {
        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        $subscription->load('user');

        return Inertia::render('admin/Subscriptions/Edit', [
            'subscription' => $subscription,
            'users' => $users,
        ]);
    }

    /**
     * Update the specified subscription.
     */
    public function update(Request $request, Subscription $subscription)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'plan_name' => ['required', 'string', 'max:255'],
            'plan_type' => ['required', 'in:monthly,yearly,lifetime'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,cancelled,expired,pending,suspended'],
            'payment_status' => ['required', 'in:paid,pending,failed,refunded'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
            'auto_renew' => ['boolean'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
        ]);

        // Handle cancellation
        if ($validated['status'] === 'cancelled' && $subscription->status !== 'cancelled') {
            $validated['cancelled_at'] = now();
        } elseif ($validated['status'] !== 'cancelled') {
            $validated['cancelled_at'] = null;
        }

        $subscription->update($validated);

        return redirect()->route('admin.subscriptions.show', $subscription)
            ->with('success', 'Subscription updated successfully.');
    }

    /**
     * Remove the specified subscription.
     */
    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('admin.subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }
}
