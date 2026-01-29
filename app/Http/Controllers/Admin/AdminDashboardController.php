<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use App\Models\Permission;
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
                'totalAdmins' => Admin::count(),
                'activeAdmins' => Admin::where('is_active', true)->count(),
                'totalRoles' => Role::count(),
                'activeRoles' => Role::where('is_active', true)->count(),
                'totalPermissions' => Permission::count(),
            ];
            $recentAdmins = Admin::latest()
                ->take(5)
                ->get()
                ->map(fn ($a) => [
                    'id' => $a->id,
                    'name' => $a->name,
                    'email' => $a->email,
                    'is_active' => $a->is_active,
                    'created_at' => $a->created_at->toISOString(),
                ]);
            return Inertia::render('admin/Dashboard', [
                'stats' => $stats,
                'recentAdmins' => $recentAdmins->toArray(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Admin dashboard failed: ' . $e->getMessage());
            return redirect()->route('admin.login')->withErrors(['dashboard' => 'Failed to load dashboard.']);
        }
    }
}

