<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // United States States
        $us = Country::where('iso_code', 'US')->first();
        if ($us) {
            $usStates = [
                ['name' => 'California', 'iso_code' => 'CA', 'is_top' => false, 'sort_order' => 1],
                ['name' => 'Texas', 'iso_code' => 'TX', 'is_top' => false, 'sort_order' => 2],
                ['name' => 'Florida', 'iso_code' => 'FL', 'is_top' => false, 'sort_order' => 3],
                ['name' => 'New York', 'iso_code' => 'NY', 'is_top' => false, 'sort_order' => 4],
                ['name' => 'Illinois', 'iso_code' => 'IL', 'is_top' => false, 'sort_order' => 5],
                ['name' => 'Pennsylvania', 'iso_code' => 'PA', 'is_top' => false, 'sort_order' => 6],
                ['name' => 'Ohio', 'iso_code' => 'OH', 'is_top' => false, 'sort_order' => 7],
                ['name' => 'Georgia', 'iso_code' => 'GA', 'is_top' => false, 'sort_order' => 8],
                ['name' => 'North Carolina', 'iso_code' => 'NC', 'is_top' => false, 'sort_order' => 9],
                ['name' => 'Michigan', 'iso_code' => 'MI', 'is_top' => false, 'sort_order' => 10],
            ];

            foreach ($usStates as $state) {
                State::create([
                    'country_id' => $us->id,
                    'name' => $state['name'],
                    'iso_code' => $state['iso_code'],
                    'slug' => Str::slug($state['name']),
                    'is_top' => $state['is_top'],
                    'sort_order' => $state['sort_order'],
                ]);
            }
        }

        // United Kingdom Countries/Regions
        $gb = Country::where('iso_code', 'GB')->first();
        if ($gb) {
            $gbRegions = [
                ['name' => 'England', 'iso_code' => 'ENG', 'is_top' => false, 'sort_order' => 1],
                ['name' => 'Scotland', 'iso_code' => 'SCT', 'is_top' => false, 'sort_order' => 2],
                ['name' => 'Wales', 'iso_code' => 'WLS', 'is_top' => false, 'sort_order' => 3],
                ['name' => 'Northern Ireland', 'iso_code' => 'NIR', 'is_top' => false, 'sort_order' => 4],
            ];

            foreach ($gbRegions as $region) {
                State::create([
                    'country_id' => $gb->id,
                    'name' => $region['name'],
                    'iso_code' => $region['iso_code'],
                    'slug' => Str::slug($region['name']),
                    'is_top' => $region['is_top'],
                    'sort_order' => $region['sort_order'],
                ]);
            }
        }

        // United Arab Emirates Emirates
        $ae = Country::where('iso_code', 'AE')->first();
        if ($ae) {
            $aeEmirates = [
                ['name' => 'Abu Dhabi', 'iso_code' => 'AZ', 'is_top' => false, 'sort_order' => 1],
                ['name' => 'Dubai', 'iso_code' => 'DU', 'is_top' => false, 'sort_order' => 2],
                ['name' => 'Sharjah', 'iso_code' => 'SH', 'is_top' => false, 'sort_order' => 3],
                ['name' => 'Ajman', 'iso_code' => 'AJ', 'is_top' => false, 'sort_order' => 4],
                ['name' => 'Ras Al Khaimah', 'iso_code' => 'RK', 'is_top' => false, 'sort_order' => 5],
                ['name' => 'Fujairah', 'iso_code' => 'FU', 'is_top' => false, 'sort_order' => 6],
                ['name' => 'Umm Al Quwain', 'iso_code' => 'UQ', 'is_top' => false, 'sort_order' => 7],
            ];

            foreach ($aeEmirates as $emirate) {
                State::create([
                    'country_id' => $ae->id,
                    'name' => $emirate['name'],
                    'iso_code' => $emirate['iso_code'],
                    'slug' => Str::slug($emirate['name']),
                    'is_top' => $emirate['is_top'],
                    'sort_order' => $emirate['sort_order'],
                ]);
            }
        }

        // Saudi Arabia Provinces
        $sa = Country::where('iso_code', 'SA')->first();
        if ($sa) {
            $saProvinces = [
                ['name' => 'Riyadh', 'iso_code' => '01', 'is_top' => false, 'sort_order' => 1],
                ['name' => 'Makkah', 'iso_code' => '02', 'is_top' => false, 'sort_order' => 2],
                ['name' => 'Al Madinah', 'iso_code' => '03', 'is_top' => false, 'sort_order' => 3],
                ['name' => 'Eastern Province', 'iso_code' => '04', 'is_top' => false, 'sort_order' => 4],
                ['name' => 'Al Qassim', 'iso_code' => '05', 'is_top' => false, 'sort_order' => 5],
                ['name' => 'Asir', 'iso_code' => '14', 'is_top' => false, 'sort_order' => 6],
                ['name' => 'Tabuk', 'iso_code' => '07', 'is_top' => false, 'sort_order' => 7],
                ['name' => 'Hail', 'iso_code' => '08', 'is_top' => false, 'sort_order' => 8],
            ];

            foreach ($saProvinces as $province) {
                State::create([
                    'country_id' => $sa->id,
                    'name' => $province['name'],
                    'iso_code' => $province['iso_code'],
                    'slug' => Str::slug($province['name']),
                    'is_top' => $province['is_top'],
                    'sort_order' => $province['sort_order'],
                ]);
            }
        }

        // Pakistan Provinces
        $pk = Country::where('iso_code', 'PK')->first();
        if ($pk) {
            $pkProvinces = [
                ['name' => 'Punjab', 'iso_code' => 'PB', 'is_top' => false, 'sort_order' => 1],
                ['name' => 'Sindh', 'iso_code' => 'SD', 'is_top' => false, 'sort_order' => 2],
                ['name' => 'Khyber Pakhtunkhwa', 'iso_code' => 'KP', 'is_top' => false, 'sort_order' => 3],
                ['name' => 'Balochistan', 'iso_code' => 'BA', 'is_top' => false, 'sort_order' => 4],
                ['name' => 'Islamabad Capital Territory', 'iso_code' => 'ICT', 'is_top' => false, 'sort_order' => 5],
                ['name' => 'Gilgit-Baltistan', 'iso_code' => 'GB', 'is_top' => false, 'sort_order' => 6],
                ['name' => 'Azad Jammu and Kashmir', 'iso_code' => 'AJK', 'is_top' => false, 'sort_order' => 7],
            ];

            foreach ($pkProvinces as $province) {
                State::create([
                    'country_id' => $pk->id,
                    'name' => $province['name'],
                    'iso_code' => $province['iso_code'],
                    'slug' => Str::slug($province['name']),
                    'is_top' => $province['is_top'],
                    'sort_order' => $province['sort_order'],
                ]);
            }
        }
    }
}
