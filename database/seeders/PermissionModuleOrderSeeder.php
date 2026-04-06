<?php

namespace Database\Seeders;

use App\Models\PermissionModuleOrder;
use Illuminate\Database\Seeder;

class PermissionModuleOrderSeeder extends Seeder
{
    /**
     * Display order for admin permission groups (matches Permission `group` values).
     * Add new modules here, then run: php artisan db:seed --class=PermissionModuleOrderSeeder
     *
     * @return list<string>
     */
    public static function orderedModuleKeys(): array
    {
        return [
            'dashboard',
            'users',
            'customers',
            'wallets',
            'orders',
            'categories',
            'custom-fields',
            'ads',
            'packages',
            'pages',
            'blogs',
            'blog-menu',
            'content',
            'notifications',
            'subscriptions',
            'admin-users',
            'roles',
            'locations',
            'contact-submissions',
            'redirect-links',
            'blacklists',
            'car-models',
            'settings',
        ];
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::orderedModuleKeys() as $index => $moduleKey) {
            PermissionModuleOrder::updateOrCreate(
                ['module_key' => $moduleKey],
                ['sort_order' => $index]
            );
        }
    }
}
