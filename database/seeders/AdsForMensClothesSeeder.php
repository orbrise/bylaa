<?php

namespace Database\Seeders;

use App\Models\Ad;
use App\Models\Category;
use App\Models\Country;
use App\Models\State;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdsForMensClothesSeeder extends Seeder
{
    /**
     * Seed 50 ads in For Sale > Fashion & Beauty > Men's Clothes category:
     * - 20 ads with packages (top, premium, gallery, spotlight)
     * - 30 normal ads without package
     * Ads are placed under Pakistan > Punjab > Lahore city areas.
     */
    public function run(): void
    {
        // Find Men's Clothes category (For Sale > Fashion & Beauty > Men's Clothes)
        $category = Category::where('name', "Men's Clothes")
            ->whereHas('parent', fn ($q) => $q->where('name', 'Fashion & Beauty'))
            ->first();

        if (!$category) {
            $this->command->warn("Category 'Men's Clothes' under Fashion & Beauty not found. Run CategorySeeder first.");
            return;
        }

        $user = User::first();
        if (!$user) {
            $this->command->warn('No user found. Run User factory or seed users first.');
            return;
        }

        // Pakistan > Punjab > Lahore
        $country = Country::where('iso_code', 'PK')->first();
        if (!$country) {
            $this->command->warn('Pakistan not found. Run CountrySeeder first.');
            return;
        }

        $state = State::where('country_id', $country->id)->where('iso_code', 'PB')->first();
        if (!$state) {
            $this->command->warn('Punjab state not found. Run StateSeeder first.');
            return;
        }

        $lahoreAreas = [
            'DHA Phase 5',
            'Gulberg III',
            'Model Town',
            'Faisal Town',
            'Johar Town',
            'Bahria Town',
            'Garden Town',
            'Defence',
            'Cantt',
            'Shadman',
        ];

        // Get packages: top-ad, premium-ad, gallery-ad, and spotlight (simple package with is_spotlight)
        $topPackage = Package::where('slug', 'top-ad')->where('status', 1)->first();
        $premiumPackage = Package::where('slug', 'premium-ad')->where('status', 1)->first();
        $galleryPackage = Package::where('slug', 'gallery-ad')->where('status', 1)->first();
        $spotlightPackage = Package::where('type', 0)->where('is_spotlight', true)->where('status', 1)->orderBy('sort_order')->first();

        if (!$topPackage || !$premiumPackage || !$galleryPackage || !$spotlightPackage) {
            $this->command->warn('Required packages not found. Run PackageSeeder first.');
            return;
        }

        // Get first option for each simple package (1 week preferred, else first available)
        $getOption = fn (Package $pkg) => $pkg->options()
            ->where('duration_value', 1)->where('duration_type', 'week')
            ->first()
            ?? $pkg->options()->orderBy('sort_order')->first();

        $topOption = $getOption($topPackage);
        $premiumOption = $getOption($premiumPackage);
        $galleryOption = $getOption($galleryPackage);
        $spotlightOption = $getOption($spotlightPackage);

        if (!$topOption || !$premiumOption || !$galleryOption || !$spotlightOption) {
            $this->command->warn('Package options not found. Run PackageSeeder first.');
            return;
        }

        $packagesConfig = [
            ['package' => $topPackage, 'option' => $topOption, 'type' => 'simple'],
            ['package' => $premiumPackage, 'option' => $premiumOption, 'type' => 'simple'],
            ['package' => $galleryPackage, 'option' => $galleryOption, 'type' => 'simple'],
            ['package' => $spotlightPackage, 'option' => $spotlightOption, 'type' => 'simple'],
        ];

        $titles = [
            "Classic White Cotton Shirt - Size M",
            "Slim Fit Chinos - Navy Blue",
            "Leather Belt - Brown",
            "Denim Jacket - Light Wash",
            "Polo T-Shirt - Black",
            "Formal Trousers - Grey",
            "Casual Sneakers - White",
            "Winter Wool Sweater - Charcoal",
            "Sports Jacket - Dark Blue",
            "Summer Shorts - Beige",
            "Tailored Waistcoat - Charcoal",
            "Textured Knit Polo - Sand",
            "Everyday Crew Tee - Black",
            "Relaxed Fit Denim - Indigo",
            "Plaid Flannel Overshirt - Olive",
            "Lightweight Bomber - Navy",
            "Classic Hoodie - Heather",
            "Smart Casual Loafers - Brown",
            "Biker Jacket - Black",
            "Athletic Joggers - Slate",
        ];

        $created = 0;
        for ($i = 0; $i < 20; $i++) {
            $config = $packagesConfig[$i % 4];
            $title = $titles[$i];
            $slug = Str::slug($title) . '-' . Str::random(6);

            $area = $lahoreAreas[$i % count($lahoreAreas)];
            $ad = Ad::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $title,
                'slug' => $slug,
                'description' => "Quality men's clothing item in great condition. " . $title,
                'price' => rand(50, 500),
                'condition' => ['new', 'used', 'used'][$i % 3],
                'phone_number' => '+923001234567',
                'address' => $area . ', Lahore',
                'city' => 'Lahore',
                'country_id' => $country->id,
                'state_id' => $state->id,
                'status' => 'active',
                'views' => rand(10, 200),
                'featured' => false,
            ]);

            $opt = $config['option'];
            $startsAt = now();
            $expiresAt = now()->addDays($opt->duration_in_days ?? 7);

            $pivotData = [
                'starts_at' => $startsAt,
                'expires_at' => $expiresAt,
                'package_option_id' => $opt->id,
                'duration_value' => $opt->duration_value,
                'duration_type' => $opt->duration_type,
                'price' => $opt->price,
                'currency' => $opt->currency ?? 'AED',
            ];

            $ad->packages()->attach($config['package']->id, $pivotData);
            $created++;
        }

        // Seed 30 normal ads (no package) in same category
        $normalTitles = [
            'Oxford Shirt - Light Blue', 'V-Neck T-Shirt - White', 'Cargo Pants - Khaki',
            'Blazer - Navy', 'Hoodie - Grey', 'Track Pants - Black', 'Dress Shoes - Brown',
            'Leather Wallet', 'Sunglasses - Aviator', 'Baseball Cap - Navy',
            'Linen Shirt - Beige', 'Corduroy Jacket - Green', 'Swim Shorts - Blue',
            'Cardigan - Charcoal', 'Joggers - Dark Grey', 'Chelsea Boots - Tan',
            'Watch Strap - Leather', 'Scarf - Checkered', 'Belt - Black',
            'Button-Down Shirt - Pink', 'Henley - Burgundy', 'Chinos - Olive',
            'Windbreaker - Red', 'Sweatpants - Heather', 'Loafers - Black',
            'Backpack - Canvas', 'Beanie - Grey', 'Gloves - Leather',
            'Zip Hoodie - Olive', 'Flannel Shirt - Plaid',
        ];

        for ($i = 0; $i < 30; $i++) {
            $title = $normalTitles[$i % count($normalTitles)] . ' #' . ($i + 1);
            $slug = Str::slug($title) . '-' . Str::random(6);
            $area = $lahoreAreas[$i % count($lahoreAreas)];

            Ad::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => $title,
                'slug' => $slug,
                'description' => "Quality men's clothing item in great condition. " . $title,
                'price' => rand(50, 500),
                'condition' => ['new', 'used', 'used'][$i % 3],
                'phone_number' => '+923001234567',
                'address' => $area . ', Lahore',
                'city' => 'Lahore',
                'country_id' => $country->id,
                'state_id' => $state->id,
                'status' => 'active',
                'views' => rand(10, 200),
                'featured' => false,
            ]);
            $created++;
        }

        $this->command->info("Created {$created} ads in Men's Clothes (20 with packages + 30 normal) under Pakistan > Punjab > Lahore.");
    }
}
