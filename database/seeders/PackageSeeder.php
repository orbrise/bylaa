<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Free',
                'short_name' => null,
                'ribbon' => null,
                'show_badge' => false,
                'price' => 0.00,
                'currency' => 'PKR',
                'promotion_time' => 0,
                'pictures_limit' => 5,
                'publication_duration' => 30,
                'facebook_ads_duration' => 0,
                'google_ads_duration' => 0,
                'twitter_ads_duration' => 0,
                'linkedin_ads_duration' => 0,
                'description' => '<p>Perfect for getting started! Post your ad with basic features.</p><ul><li>5 pictures per listing</li><li>30 days publication</li><li>Standard listing visibility</li></ul>',
                'position' => 1,
                'recommended' => false,
                'active' => true,
            ],
            [
                'name' => 'Standard',
                'short_name' => 'STD',
                'ribbon' => null,
                'show_badge' => false,
                'price' => 500.00,
                'currency' => 'PKR',
                'promotion_time' => 7,
                'pictures_limit' => 10,
                'publication_duration' => 60,
                'facebook_ads_duration' => 0,
                'google_ads_duration' => 0,
                'twitter_ads_duration' => 0,
                'linkedin_ads_duration' => 0,
                'description' => '<p>Get more visibility with our standard package.</p><ul><li>10 pictures per listing</li><li>60 days publication</li><li>7 days promotion</li><li>Enhanced visibility</li></ul>',
                'position' => 2,
                'recommended' => false,
                'active' => true,
            ],
            [
                'name' => 'Premium',
                'short_name' => 'PRE',
                'ribbon' => 'premium',
                'show_badge' => true,
                'price' => 1500.00,
                'currency' => 'PKR',
                'promotion_time' => 14,
                'pictures_limit' => 20,
                'publication_duration' => 90,
                'facebook_ads_duration' => 0,
                'google_ads_duration' => 0,
                'twitter_ads_duration' => 0,
                'linkedin_ads_duration' => 0,
                'description' => '<p>Premium package for maximum exposure.</p><ul><li>20 pictures per listing</li><li>90 days publication</li><li>14 days promotion</li><li>Premium ribbon badge</li><li>Top placement priority</li></ul>',
                'position' => 3,
                'recommended' => true,
                'active' => true,
            ],
            [
                'name' => 'Urgent',
                'short_name' => 'URG',
                'ribbon' => 'hot',
                'show_badge' => true,
                'price' => 2500.00,
                'currency' => 'PKR',
                'promotion_time' => 30,
                'pictures_limit' => 25,
                'publication_duration' => 120,
                'facebook_ads_duration' => 0,
                'google_ads_duration' => 0,
                'twitter_ads_duration' => 0,
                'linkedin_ads_duration' => 0,
                'description' => '<p>For urgent listings that need immediate attention.</p><ul><li>25 pictures per listing</li><li>120 days publication</li><li>30 days promotion</li><li>Hot ribbon badge</li><li>Highest priority placement</li></ul>',
                'position' => 4,
                'recommended' => false,
                'active' => true,
            ],
            [
                'name' => 'Business',
                'short_name' => 'BIZ',
                'ribbon' => 'business',
                'show_badge' => true,
                'price' => 5000.00,
                'currency' => 'PKR',
                'promotion_time' => 60,
                'pictures_limit' => 50,
                'publication_duration' => 180,
                'facebook_ads_duration' => 7,
                'google_ads_duration' => 7,
                'twitter_ads_duration' => 0,
                'linkedin_ads_duration' => 0,
                'description' => '<p>Perfect for businesses looking to maximize their reach.</p><ul><li>50 pictures per listing</li><li>180 days publication</li><li>60 days promotion</li><li>Business ribbon badge</li><li>7 days Facebook & Google ads</li><li>Priority support</li></ul>',
                'position' => 5,
                'recommended' => false,
                'active' => true,
            ],
            [
                'name' => 'Enterprise',
                'short_name' => 'ENT',
                'ribbon' => 'enterprise',
                'show_badge' => true,
                'price' => 10000.00,
                'currency' => 'PKR',
                'promotion_time' => 90,
                'pictures_limit' => 100,
                'publication_duration' => 365,
                'facebook_ads_duration' => 30,
                'google_ads_duration' => 30,
                'twitter_ads_duration' => 15,
                'linkedin_ads_duration' => 15,
                'description' => '<p>The ultimate package for maximum exposure across all channels.</p><ul><li>100 pictures per listing</li><li>365 days publication</li><li>90 days promotion</li><li>Enterprise ribbon badge</li><li>30 days Facebook & Google ads</li><li>15 days Twitter & LinkedIn ads</li><li>Dedicated account manager</li></ul>',
                'position' => 6,
                'recommended' => false,
                'active' => true,
            ],
        ];

        foreach ($packages as $packageData) {
            Package::updateOrCreate(
                ['name' => $packageData['name']],
                $packageData
            );
        }

        $this->command->info('Packages seeded successfully!');
    }
}

