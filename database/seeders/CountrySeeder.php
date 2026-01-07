<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            ['name' => 'United States', 'iso_code' => 'US', 'is_top' => false, 'sort_order' => 1],
            ['name' => 'United Kingdom', 'iso_code' => 'GB', 'is_top' => false, 'sort_order' => 2],
            ['name' => 'United Arab Emirates', 'iso_code' => 'AE', 'is_top' => false, 'sort_order' => 3],
            ['name' => 'Saudi Arabia', 'iso_code' => 'SA', 'is_top' => false, 'sort_order' => 4],
            ['name' => 'Pakistan', 'iso_code' => 'PK', 'is_top' => false, 'sort_order' => 5],
        ];

        foreach ($countries as $country) {
            Country::create([
                'name' => $country['name'],
                'iso_code' => $country['iso_code'],
                'slug' => Str::slug($country['name']),
                'is_top' => $country['is_top'],
                'sort_order' => $country['sort_order'],
            ]);
        }
    }
}
