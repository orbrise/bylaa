<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and permissions first
        $this->call([
            RolePermissionSeeder::class,
            SpatieModulePermissionSeeder::class,
        ]);

        // Seed admin users
        $this->call([
            AdminSeeder::class,
        ]);

        // Seed categories and attributes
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

        // Update cities and city areas from CSV (if files exist)
        $this->call([
            CitiesUpdateFromCsvSeeder::class,
            CityAreasUpdateFromCsvSeeder::class,
        ]);

        // Seed car companies and field options (for car category)
        $this->call([
            CarCompanySeeder::class,
            FieldOptionsCarSeeder::class,
        ]);

        // Seed subscriptions
        $this->call([
            SubscriptionSeeder::class,
        ]);

        // Seed packages and pages
        $this->call([
            PackageSeeder::class,
            PageSeeder::class,
            WebsitePageSeeder::class,
        ]);

        // Seed blog categories and blog posts
        $this->call([
            BlogCategorySeeder::class,
            BlogPostSeeder::class,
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
