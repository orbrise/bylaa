<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard(): Response
    {
        $admin = Auth::guard('admin')->user();
        
        // Get statistics
        $stats = [
            'totalAdmins' => Admin::count(),
            'activeAdmins' => Admin::where('is_active', true)->count(),
            'totalRoles' => Role::count(),
            'activeRoles' => Role::where('is_active', true)->count(),
            'totalPermissions' => Permission::count(),
        ];

        // Get recent admins (last 5)
        $recentAdmins = Admin::latest()
            ->take(5)
            ->get()
            ->map(function ($admin) {
                return [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'is_active' => $admin->is_active,
                    'created_at' => $admin->created_at->toISOString(),
                ];
            });

        return Inertia::render('admin/Dashboard', [
            'stats' => $stats,
            'recentAdmins' => $recentAdmins->toArray(),
        ]);
    }
}

