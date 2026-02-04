<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds default category content with wildcards for dynamic replacement.
     */
    public function run(): void
    {
        // Ensure only one default exists: unset any existing default
        Content::where('is_default', true)->update(['is_default' => false]);

        Content::updateOrCreate(
            ['is_default' => true],
            [
                'title' => config('app.name') . ' - Buy and sell in {city} {state} {country}',
                'description' => 'Find thousands of ads in {category} and {sub_categories} in {city}, {state}, {country}. ' . config('app.name') . ' - your local classifieds.',
                'keywords' => '{category}, {sub_categories}, {city}, {state}, {country}, classifieds, buy, sell, ' . config('app.name'),
                'content' => '<p>Welcome to ' . config('app.name') . '. Find cars for sale, property for rent, and more in {city} {state} {country}. Discover thousands of ads in {category} and {sub_categories}.</p>',
                'tags' => '{category}, {sub_categories}, {city}, {state}, {country}',
                'category_id' => null,
                'subcategory_id' => null,
                'city_id' => null,
                'state_id' => null,
                'country_id' => null,
                'is_default' => true,
            ]
        );
    }
}
