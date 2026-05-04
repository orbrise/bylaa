<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Package;
use App\Models\PackageOption;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear all existing data (delete in order to respect foreign keys)
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        PackageOption::truncate();
        Package::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get default country (or create one if needed)
        $defaultCountry = Country::first();
        if (!$defaultCountry) {
            $defaultCountry = Country::create([
                'name' => 'Pakistan',
                'iso_code' => 'PK',
                'slug' => 'pakistan',
                'is_top' => true,
                'sort_order' => 1,
            ]);
        }

        // Create Simple Packages with multiple options
        $simplePackages = [
            [
                'type' => 0, // Simple
                'slug' => 'top-ad',
                'title' => 'Top Ad',
                'short_description' => 'Sends your ad to the top of users\' search results',
                'country_id' => $defaultCountry->id,
                'description' => '<p>Sends your ad to the top of users\' search results.</p>',
                'sort_order' => 1,
                'recommended' => true,
                'status' => 1,
                'is_ribbon' => false,
                'number_of_item_display' => 6,
                'options' => [
                    [
                        'duration_value' => 1,
                        'duration_type' => 'week',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                    [
                        'duration_value' => 2,
                        'duration_type' => 'week',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                    [
                        'duration_value' => 1,
                        'duration_type' => 'month',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                ],
            ],
            [
                'type' => 0, // Simple
                'slug' => 'gallery-ad',
                'title' => 'Gallery Ad',
                'short_description' => 'Showcases your ad in a special gallery in a privileged position',
                'country_id' => $defaultCountry->id,
                'description' => '<p>Showcases your ad in a special gallery in a privileged position.</p>',
                'sort_order' => 2,
                'recommended' => true,
                'status' => 1,
                'is_ribbon' => false,
                'number_of_item_display' => 6,
                'options' => [
                    [
                        'duration_value' => 1,
                        'duration_type' => 'week',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                    [
                        'duration_value' => 2,
                        'duration_type' => 'week',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                    [
                        'duration_value' => 1,
                        'duration_type' => 'month',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                ],
            ],
            [
                'type' => 0, // Simple
                'slug' => 'premium-ad',
                'title' => 'Premium Ad',
                'short_description' => 'Highlights your ad and gives it the \'Premium\' label',
                'country_id' => $defaultCountry->id,
                'description' => '<p>Highlights your ad and gives it the \'Premium\' label.</p>',
                'sort_order' => 3,
                'recommended' => true,
                'status' => 1,
                'is_ribbon' => false,
                'number_of_item_display' => 6,
                'is_spotlight' => false,
                'options' => [
                    [
                        'duration_value' => 1,
                        'duration_type' => 'week',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                    [
                        'duration_value' => 2,
                        'duration_type' => 'week',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                    [
                        'duration_value' => 1,
                        'duration_type' => 'month',
                        'price' => 29.00,
                        'currency' => 'AED',
                    ],
                ],
            ],
            [
                'type' => 0,
                'slug' => 'spotlight-ad',
                'title' => 'Spot Light',
                'short_description' => 'Maximum visibility in the Spotlight carousel on category pages',
                'country_id' => $defaultCountry->id,
                'description' => '<p>Spotlight placement for your ad.</p>',
                'sort_order' => 4,
                'recommended' => false,
                'status' => 1,
                'is_ribbon' => false,
                'number_of_item_display' => 6,
                'is_spotlight' => true,
                'options' => [
                    [
                        'duration_value' => 1,
                        'duration_type' => 'week',
                        'price' => 39.00,
                        'currency' => 'AED',
                    ],
                    [
                        'duration_value' => 2,
                        'duration_type' => 'week',
                        'price' => 59.00,
                        'currency' => 'AED',
                    ],
                    [
                        'duration_value' => 1,
                        'duration_type' => 'month',
                        'price' => 99.00,
                        'currency' => 'AED',
                    ],
                ],
            ],
        ];

        $createdSimplePackages = [];
        foreach ($simplePackages as $packageData) {
            $options = $packageData['options'];
            unset($packageData['options']);

            $package = Package::create($packageData);
            
            // Create package options
            foreach ($options as $index => $option) {
                PackageOption::create([
                    'package_id' => $package->id,
                    'duration_value' => $option['duration_value'],
                    'duration_type' => $option['duration_type'],
                    'price' => $option['price'],
                    'currency' => $option['currency'],
                    'sort_order' => $index,
                ]);
            }

            $createdSimplePackages[] = $package;
        }

        // Create Promotion Packages
        $promotionPackages = [
            [
                'type' => 1, // Promotion
                'slug' => 'plus-package',
                'title' => 'Plus Package',
                'short_description' => '1 month Top Ad + 2 weeks free Premium Ad',
                'description' => '<p>Get 1 month Top Ad plus 2 weeks free Premium Ad.</p>',
                'price' => 116.00,
                'currency' => 'AED',
                'sort_order' => 1,
                'recommended' => true,
                'status' => 1,
                'is_ribbon' => true,
                'ribbon_color' => '#f97316', // Orange-red
                'simple_packages' => [
                    [
                        'id' => $createdSimplePackages[0]->id, // Top Ad
                        'duration_value' => 1,
                        'duration_type' => 'month',
                    ],
                    [
                        'id' => $createdSimplePackages[2]->id, // Premium Ad
                        'duration_value' => 2,
                        'duration_type' => 'week',
                    ],
                ],
            ],
            [
                'type' => 1, // Promotion
                'slug' => 'pro-package',
                'title' => 'Pro Package',
                'short_description' => '1 month Top Ad + 1 month Gallery Ad + 1 month FREE Premium Ad',
                'description' => '<p>The ultimate package combining Top Ad, Gallery Ad, and Premium Ad.</p>',
                'price' => 232.00,
                'currency' => 'AED',
                'sort_order' => 2,
                'recommended' => true,
                'status' => 1,
                'is_ribbon' => true,
                'ribbon_color' => '#14b8a6', // Teal-blue
                'simple_packages' => [
                    [
                        'id' => $createdSimplePackages[0]->id, // Top Ad - 1 month
                        'duration_value' => 1,
                        'duration_type' => 'month',
                    ],
                    [
                        'id' => $createdSimplePackages[1]->id, // Gallery Ad - 1 month
                        'duration_value' => 1,
                        'duration_type' => 'month',
                    ],
                    [
                        'id' => $createdSimplePackages[2]->id, // Premium Ad - 1 month FREE
                        'duration_value' => 1,
                        'duration_type' => 'month',
                    ],
                ],
            ],
        ];

        foreach ($promotionPackages as $promoData) {
            $simplePackages = $promoData['simple_packages'];
            unset($promoData['simple_packages']);

            $package = Package::create($promoData);

            // Attach simple packages with selected options
            $syncData = [];
            foreach ($simplePackages as $index => $simplePackage) {
                // Find the package option that matches the duration
                $targetPackage = Package::find($simplePackage['id']);
                if ($targetPackage) {
                    $matchingOption = $targetPackage->options()
                        ->where('duration_value', $simplePackage['duration_value'])
                        ->where('duration_type', $simplePackage['duration_type'])
                        ->first();
                    
                    if ($matchingOption) {
                        $syncData[$simplePackage['id']] = [
                            'package_option_id' => $matchingOption->id,
                            'sort_order' => $index,
                        ];
                    }
                }
            }

            $package->simplePackages()->sync($syncData);
        }

        // Create Boost Packages
        $boostPackages = [
            [
                'type' => 2, // Boost
                'slug' => 'pole-position',
                'title' => 'Pole Position',
                'short_description' => 'Your ad appear above all other ads.',
                'description' => '<p>Your ad appear above all other ads.</p>',
                'price' => 10.00,
                'currency' => 'AED',
                'sort_order' => 1,
                'recommended' => false,
                'status' => 1,
                'is_ribbon' => false,
                'boost_options' => ['nationwide'],
            ],
            [
                'type' => 2, // Boost
                'slug' => 'city-extension',
                'title' => 'City Extension',
                'short_description' => 'Sharjah| Ajman | Umm al-Quwain | Al Jazirah. Your ad will appear as a sponsored ad in other cities of your region',
                'description' => '<p>Your ad will appear as a sponsored ad in other cities of your region.</p>',
                'price' => 15.00,
                'currency' => 'AED',
                'sort_order' => 2,
                'recommended' => false,
                'status' => 1,
                'is_ribbon' => false,
                'boost_options' => ['city'],
            ],
            [
                'type' => 2, // Boost
                'slug' => 'city-extension-nationalwide',
                'title' => 'City Extension Nationwide',
                'short_description' => 'Your ad will appear in all cities of the United Arab Emirates',
                'description' => '<p>Your ad will appear in all cities of the United Arab Emirates.</p>',
                'price' => 20.00,
                'currency' => 'AED',
                'sort_order' => 3,
                'recommended' => false,
                'status' => 1,
                'is_ribbon' => false,
                'boost_options' => ['nationwide'],
            ],
        ];

        foreach ($boostPackages as $boostData) {
            Package::create($boostData);
        }

        $this->command->info('Packages seeded successfully!');
        $this->command->info('Created ' . count($createdSimplePackages) . ' simple packages with multiple options.');
        $this->command->info('Created ' . count($promotionPackages) . ' promotion packages.');
        $this->command->info('Created ' . count($boostPackages) . ' boost packages.');
        
    }
}
