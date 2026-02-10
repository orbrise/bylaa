<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Seed roles and permissions first
        $this->call([
            RolePermissionSeeder::class,
        ]);

        // Seed admin users
        $this->call([
            AdminSeeder::class,
        ]);

        $this->call([
            CategorySeeder::class,
            CategoryAttributeSeeder::class,
        ]);

        // Seed locations (countries, states, cities)
        $this->call([
            CountrySeeder::class,
            StateSeeder::class,
            CitySeeder::class,
        ]);

        // Seed subscriptions
        $this->call([
            SubscriptionSeeder::class,
        ]);

        // Seed packages and pages
        $this->call([
            PackageSeeder::class,
            PageSeeder::class,
        ]);

        // Default category content (meta/templates with wildcards)
        $this->call([
            ContentSeeder::class,
        ]);

        // Seed sample ads in Men's Clothes with packages
        $this->call([
            AdsForMensClothesSeeder::class,
        ]);
    }
}
