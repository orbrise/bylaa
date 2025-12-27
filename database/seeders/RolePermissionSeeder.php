<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'group' => 'dashboard'],

            // Users Management
            ['name' => 'View Users', 'group' => 'users'],
            ['name' => 'Create Users', 'group' => 'users'],
            ['name' => 'Edit Users', 'group' => 'users'],
            ['name' => 'Delete Users', 'group' => 'users'],

            // Ads Management
            ['name' => 'View Ads', 'group' => 'ads'],
            ['name' => 'Create Ads', 'group' => 'ads'],
            ['name' => 'Edit Ads', 'group' => 'ads'],
            ['name' => 'Delete Ads', 'group' => 'ads'],
            ['name' => 'Approve Ads', 'group' => 'ads'],
            ['name' => 'Reject Ads', 'group' => 'ads'],

            // Categories Management
            ['name' => 'View Categories', 'group' => 'categories'],
            ['name' => 'Create Categories', 'group' => 'categories'],
            ['name' => 'Edit Categories', 'group' => 'categories'],
            ['name' => 'Delete Categories', 'group' => 'categories'],

            // Admin Users Management
            ['name' => 'View Admin Users', 'group' => 'admin-users'],
            ['name' => 'Create Admin Users', 'group' => 'admin-users'],
            ['name' => 'Edit Admin Users', 'group' => 'admin-users'],
            ['name' => 'Delete Admin Users', 'group' => 'admin-users'],

            // Roles & Permissions Management
            ['name' => 'View Roles', 'group' => 'roles'],
            ['name' => 'Create Roles', 'group' => 'roles'],
            ['name' => 'Edit Roles', 'group' => 'roles'],
            ['name' => 'Delete Roles', 'group' => 'roles'],
            ['name' => 'Manage Permissions', 'group' => 'roles'],

            // Settings
            ['name' => 'View Settings', 'group' => 'settings'],
            ['name' => 'Edit Settings', 'group' => 'settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }

        // Create Roles
        $superAdmin = Role::firstOrCreate(
            ['name' => 'Super Admin'],
            [
                'description' => 'Has full access to all features and settings',
                'is_active' => true,
            ]
        );

        $admin = Role::firstOrCreate(
            ['name' => 'Admin'],
            [
                'description' => 'Can manage users, ads, and categories',
                'is_active' => true,
            ]
        );

        $moderator = Role::firstOrCreate(
            ['name' => 'Moderator'],
            [
                'description' => 'Can approve/reject ads and manage content',
                'is_active' => true,
            ]
        );

        $viewer = Role::firstOrCreate(
            ['name' => 'Viewer'],
            [
                'description' => 'Can only view dashboard and reports',
                'is_active' => true,
            ]
        );

        // Assign all permissions to Super Admin
        $superAdmin->syncPermissions(Permission::pluck('name')->toArray());

        // Assign permissions to Admin role
        $admin->syncPermissions([
            'View Dashboard',
            'View Users', 'Create Users', 'Edit Users', 'Delete Users',
            'View Ads', 'Create Ads', 'Edit Ads', 'Delete Ads', 'Approve Ads', 'Reject Ads',
            'View Categories', 'Create Categories', 'Edit Categories', 'Delete Categories',
            'View Settings',
        ]);

        // Assign permissions to Moderator role
        $moderator->syncPermissions([
            'View Dashboard',
            'View Ads', 'Approve Ads', 'Reject Ads',
            'View Categories',
            'View Users',
        ]);

        // Assign permissions to Viewer role
        $viewer->syncPermissions([
            'View Dashboard',
            'View Ads',
            'View Categories',
            'View Users',
        ]);
    }
}
