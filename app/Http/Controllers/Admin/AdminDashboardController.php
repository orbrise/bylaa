<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard(): Response|RedirectResponse
    {
        try {
            $admin = Auth::guard('admin')->user();
            $stats = [
                'totalCustomers' => 0,
                'totalAds' => 0,
                'totalOrders' => 0,
            ];
            if ($admin->hasRole('Super Admin') || $admin->hasPermission('View Customers')) {
                $stats['totalCustomers'] = User::count();
            }
            if ($admin->hasRole('Super Admin') || $admin->hasPermission('View Ads')) {
                $stats['totalAds'] = Ad::count();
            }
            if ($admin->hasRole('Super Admin') || $admin->hasPermission('View Orders')) {
                $stats['totalOrders'] = Order::count();
            }

            $recentCustomers = collect();
            if ($admin->hasRole('Super Admin') || $admin->hasPermission('View Customers')) {
                $recentCustomers = User::query()
                    ->latest()
                    ->take(50)
                    ->get(['id', 'name', 'email', 'created_at'])
                    ->map(fn ($u) => [
                        'id' => $u->id,
                        'name' => $u->name,
                        'email' => $u->email,
                        'created_at' => $u->created_at->toISOString(),
                    ]);
            }

            $recentAds = collect();
            if ($admin->hasRole('Super Admin') || $admin->hasPermission('View Ads')) {
                $recentAds = Ad::query()
                    ->with(['user:id,name'])
                    ->latest()
                    ->take(5)
                    ->get(['id', 'user_id', 'title', 'status', 'created_at'])
                    ->map(fn ($ad) => [
                        'id' => $ad->id,
                        'title' => $ad->title,
                        'status' => $ad->status,
                        'created_at' => $ad->created_at->toISOString(),
                        'user_name' => $ad->user?->name,
                    ]);
            }

            $recentOrders = collect();
            if ($admin->hasRole('Super Admin') || $admin->hasPermission('View Orders')) {
                $recentOrders = Order::query()
                    ->with(['user:id,name,email'])
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(fn ($o) => [
                        'id' => $o->id,
                        'total' => (string) $o->total,
                        'currency' => $o->currency ?: 'AED',
                        'order_status' => (int) $o->order_status,
                        'payment_status' => (int) $o->payment_status,
                        'created_at' => $o->created_at->toISOString(),
                        'user_name' => $o->user?->name,
                        'user_email' => $o->user?->email,
                    ]);
            }

            return Inertia::render('admin/Dashboard', [
                'stats' => $stats,
                'recentCustomers' => $recentCustomers->toArray(),
                'recentAds' => $recentAds->toArray(),
                'recentOrders' => $recentOrders->toArray(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin dashboard failed: ' . $e->getMessage());
            return redirect()->route('admin.login')->withErrors(['dashboard' => 'Failed to load dashboard.']);
        }
    }
}

