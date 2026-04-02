<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * CRUD action labels used across modules.
     *
     * @var array<string, string>
     */
    private array $crudActions = [
        'view' => 'View',
        'create' => 'Create',
        'edit' => 'Edit',
        'delete' => 'Delete',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'View Dashboard', 'group' => 'dashboard'],

            ['name' => 'View Users', 'group' => 'users'],
            ['name' => 'Create Users', 'group' => 'users'],
            ['name' => 'Edit Users', 'group' => 'users'],
            ['name' => 'Delete Users', 'group' => 'users'],

            ['name' => 'View Customers', 'group' => 'customers'],
            ['name' => 'Edit Customers', 'group' => 'customers'],

            ['name' => 'View Wallets', 'group' => 'wallets'],
            ['name' => 'Manage Wallets', 'group' => 'wallets'],
            ['name' => 'View Transfer Requests', 'group' => 'wallets'],
            ['name' => 'Manage Transfer Requests', 'group' => 'wallets'],
            ['name' => 'View Wallet Transactions', 'group' => 'wallets'],

            ['name' => 'View Orders', 'group' => 'orders'],

            ['name' => 'View Categories', 'group' => 'categories'],
            ['name' => 'Create Categories', 'group' => 'categories'],
            ['name' => 'Edit Categories', 'group' => 'categories'],
            ['name' => 'Delete Categories', 'group' => 'categories'],

            ['name' => 'View Custom Fields', 'group' => 'custom-fields'],
            ['name' => 'Manage Custom Fields', 'group' => 'custom-fields'],

            ['name' => 'View Ads', 'group' => 'ads'],
            ['name' => 'Create Ads', 'group' => 'ads'],
            ['name' => 'Edit Ads', 'group' => 'ads'],
            ['name' => 'Delete Ads', 'group' => 'ads'],
            ['name' => 'Approve Ads', 'group' => 'ads'],
            ['name' => 'Reject Ads', 'group' => 'ads'],

            ['name' => 'View Packages', 'group' => 'packages'],
            ['name' => 'Create Packages', 'group' => 'packages'],
            ['name' => 'Edit Packages', 'group' => 'packages'],
            ['name' => 'Delete Packages', 'group' => 'packages'],

            ['name' => 'View Pages', 'group' => 'pages'],
            ['name' => 'Create Pages', 'group' => 'pages'],
            ['name' => 'Edit Pages', 'group' => 'pages'],
            ['name' => 'Delete Pages', 'group' => 'pages'],

            ['name' => 'View Blogs', 'group' => 'blogs'],
            ['name' => 'Create Blogs', 'group' => 'blogs'],
            ['name' => 'Edit Blogs', 'group' => 'blogs'],
            ['name' => 'Delete Blogs', 'group' => 'blogs'],
            ['name' => 'View Blog Menu', 'group' => 'blog-menu'],
            ['name' => 'Manage Blog Menu', 'group' => 'blog-menu'],

            ['name' => 'View Content', 'group' => 'content'],
            ['name' => 'Edit Content', 'group' => 'content'],

            ['name' => 'View Notifications', 'group' => 'notifications'],
            ['name' => 'Manage Notifications', 'group' => 'notifications'],

            ['name' => 'View Subscriptions', 'group' => 'subscriptions'],
            ['name' => 'Manage Subscriptions', 'group' => 'subscriptions'],

            ['name' => 'View Admin Users', 'group' => 'admin-users'],
            ['name' => 'Create Admin Users', 'group' => 'admin-users'],
            ['name' => 'Edit Admin Users', 'group' => 'admin-users'],
            ['name' => 'Delete Admin Users', 'group' => 'admin-users'],

            ['name' => 'View Roles', 'group' => 'roles'],
            ['name' => 'Create Roles', 'group' => 'roles'],
            ['name' => 'Edit Roles', 'group' => 'roles'],
            ['name' => 'Delete Roles', 'group' => 'roles'],
            ['name' => 'Manage Permissions', 'group' => 'roles'],

            ['name' => 'View Locations', 'group' => 'locations'],
            ['name' => 'Manage Locations', 'group' => 'locations'],

            ['name' => 'View Contact Submissions', 'group' => 'contact-submissions'],

            ['name' => 'View Redirect Links', 'group' => 'redirect-links'],
            ['name' => 'Manage Redirect Links', 'group' => 'redirect-links'],

            ['name' => 'View Blacklists', 'group' => 'blacklists'],
            ['name' => 'Manage Blacklists', 'group' => 'blacklists'],

            ['name' => 'View Car Models', 'group' => 'car-models'],
            ['name' => 'Manage Car Models', 'group' => 'car-models'],

            ['name' => 'View Settings', 'group' => 'settings'],
            ['name' => 'Edit Settings', 'group' => 'settings'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }

        Permission::query()
            ->whereIn('name', ['View Custom Fields', 'Manage Custom Fields'])
            ->update(['group' => 'custom-fields']);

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

        $superAdmin->syncPermissions(Permission::pluck('name')->toArray());

        $admin->syncPermissions([
            'View Dashboard',
            'View Users', 'Create Users', 'Edit Users', 'Delete Users',
            'View Customers', 'Edit Customers',
            'View Wallets', 'Manage Wallets', 'View Transfer Requests', 'Manage Transfer Requests', 'View Wallet Transactions',
            'View Orders',
            'View Ads', 'Create Ads', 'Edit Ads', 'Delete Ads', 'Approve Ads', 'Reject Ads',
            'View Categories', 'Create Categories', 'Edit Categories', 'Delete Categories',
            'View Custom Fields', 'Manage Custom Fields',
            'View Packages', 'Create Packages', 'Edit Packages', 'Delete Packages',
            'View Pages', 'Create Pages', 'Edit Pages', 'Delete Pages',
            'View Blogs', 'Create Blogs', 'Edit Blogs', 'Delete Blogs',
            'View Blog Menu', 'Manage Blog Menu',
            'View Content', 'Edit Content',
            'View Notifications', 'Manage Notifications',
            'View Subscriptions', 'Manage Subscriptions',
            'View Admin Users', 'Create Admin Users', 'Edit Admin Users', 'Delete Admin Users',
            'View Roles', 'Create Roles', 'Edit Roles',
            'View Locations', 'Manage Locations',
            'View Contact Submissions',
            'View Redirect Links', 'Manage Redirect Links',
            'View Blacklists', 'Manage Blacklists',
            'View Car Models', 'Manage Car Models',
            'View Settings', 'Edit Settings',
        ]);

        $moderator->syncPermissions([
            'View Dashboard',
            'View Ads', 'Edit Ads', 'Approve Ads', 'Reject Ads',
            'View Categories',
            'View Users',
            'View Blogs', 'View Content',
            'View Blog Menu',
        ]);

        $viewer->syncPermissions([
            'View Dashboard',
            'View Ads',
            'View Categories',
            'View Users',
            'View Orders',
        ]);
    }
}
