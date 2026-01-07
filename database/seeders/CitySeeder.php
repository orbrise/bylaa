<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // United States Cities
        $us = Country::where('iso_code', 'US')->first();
        if ($us) {
            $california = State::where('country_id', $us->id)->where('iso_code', 'CA')->first();
            $texas = State::where('country_id', $us->id)->where('iso_code', 'TX')->first();
            $florida = State::where('country_id', $us->id)->where('iso_code', 'FL')->first();
            $newYork = State::where('country_id', $us->id)->where('iso_code', 'NY')->first();
            $illinois = State::where('country_id', $us->id)->where('iso_code', 'IL')->first();

            if ($california) {
                $this->createCities($us->id, $california->id, [
                    ['name' => 'Los Angeles', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'San Francisco', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'San Diego', 'is_top' => false, 'sort_order' => 3],
                    ['name' => 'Sacramento', 'is_top' => false, 'sort_order' => 4],
                    ['name' => 'San Jose', 'is_top' => false, 'sort_order' => 5],
                    ['name' => 'Oakland', 'is_top' => false, 'sort_order' => 6],
                    ['name' => 'Fresno', 'is_top' => false, 'sort_order' => 7],
                ]);
            }

            if ($texas) {
                $this->createCities($us->id, $texas->id, [
                    ['name' => 'Houston', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Dallas', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Austin', 'is_top' => false, 'sort_order' => 3],
                    ['name' => 'San Antonio', 'is_top' => false, 'sort_order' => 4],
                    ['name' => 'Fort Worth', 'is_top' => false, 'sort_order' => 5],
                ]);
            }

            if ($florida) {
                $this->createCities($us->id, $florida->id, [
                    ['name' => 'Miami', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Tampa', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Orlando', 'is_top' => false, 'sort_order' => 3],
                    ['name' => 'Jacksonville', 'is_top' => false, 'sort_order' => 4],
                ]);
            }

            if ($newYork) {
                $this->createCities($us->id, $newYork->id, [
                    ['name' => 'New York City', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Buffalo', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Rochester', 'is_top' => false, 'sort_order' => 3],
                    ['name' => 'Albany', 'is_top' => false, 'sort_order' => 4],
                ]);
            }

            if ($illinois) {
                $this->createCities($us->id, $illinois->id, [
                    ['name' => 'Chicago', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Aurora', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Naperville', 'is_top' => false, 'sort_order' => 3],
                ]);
            }
        }

        // United Kingdom Cities
        $gb = Country::where('iso_code', 'GB')->first();
        if ($gb) {
            $england = State::where('country_id', $gb->id)->where('iso_code', 'ENG')->first();
            $scotland = State::where('country_id', $gb->id)->where('iso_code', 'SCT')->first();
            $wales = State::where('country_id', $gb->id)->where('iso_code', 'WLS')->first();
            $northernIreland = State::where('country_id', $gb->id)->where('iso_code', 'NIR')->first();

            if ($england) {
                $this->createCities($gb->id, $england->id, [
                    ['name' => 'London', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Manchester', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Birmingham', 'is_top' => false, 'sort_order' => 3],
                    ['name' => 'Liverpool', 'is_top' => false, 'sort_order' => 4],
                    ['name' => 'Leeds', 'is_top' => false, 'sort_order' => 5],
                    ['name' => 'Sheffield', 'is_top' => false, 'sort_order' => 6],
                    ['name' => 'Bristol', 'is_top' => false, 'sort_order' => 7],
                ]);
            }

            if ($scotland) {
                $this->createCities($gb->id, $scotland->id, [
                    ['name' => 'Edinburgh', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Glasgow', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Aberdeen', 'is_top' => false, 'sort_order' => 3],
                ]);
            }

            if ($wales) {
                $this->createCities($gb->id, $wales->id, [
                    ['name' => 'Cardiff', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Swansea', 'is_top' => false, 'sort_order' => 2],
                ]);
            }

            if ($northernIreland) {
                $this->createCities($gb->id, $northernIreland->id, [
                    ['name' => 'Belfast', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Derry', 'is_top' => false, 'sort_order' => 2],
                ]);
            }
        }

        // United Arab Emirates Cities
        $ae = Country::where('iso_code', 'AE')->first();
        if ($ae) {
            $abuDhabi = State::where('country_id', $ae->id)->where('iso_code', 'AZ')->first();
            $dubai = State::where('country_id', $ae->id)->where('iso_code', 'DU')->first();
            $sharjah = State::where('country_id', $ae->id)->where('iso_code', 'SH')->first();
            $ajman = State::where('country_id', $ae->id)->where('iso_code', 'AJ')->first();

            if ($abuDhabi) {
                $this->createCities($ae->id, $abuDhabi->id, [
                    ['name' => 'Abu Dhabi', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Al Ain', 'is_top' => false, 'sort_order' => 2],
                ]);
            }

            if ($dubai) {
                $this->createCities($ae->id, $dubai->id, [
                    ['name' => 'Dubai', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Jebel Ali', 'is_top' => false, 'sort_order' => 2],
                ]);
            }

            if ($sharjah) {
                $this->createCities($ae->id, $sharjah->id, [
                    ['name' => 'Sharjah', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Khor Fakkan', 'is_top' => false, 'sort_order' => 2],
                ]);
            }

            if ($ajman) {
                $this->createCities($ae->id, $ajman->id, [
                    ['name' => 'Ajman', 'is_top' => false, 'sort_order' => 1],
                ]);
            }
        }

        // Saudi Arabia Cities
        $sa = Country::where('iso_code', 'SA')->first();
        if ($sa) {
            $riyadh = State::where('country_id', $sa->id)->where('iso_code', '01')->first();
            $makkah = State::where('country_id', $sa->id)->where('iso_code', '02')->first();
            $madinah = State::where('country_id', $sa->id)->where('iso_code', '03')->first();
            $easternProvince = State::where('country_id', $sa->id)->where('iso_code', '04')->first();

            if ($riyadh) {
                $this->createCities($sa->id, $riyadh->id, [
                    ['name' => 'Riyadh', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Diriyah', 'is_top' => false, 'sort_order' => 2],
                ]);
            }

            if ($makkah) {
                $this->createCities($sa->id, $makkah->id, [
                    ['name' => 'Mecca', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Jeddah', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Taif', 'is_top' => false, 'sort_order' => 3],
                ]);
            }

            if ($madinah) {
                $this->createCities($sa->id, $madinah->id, [
                    ['name' => 'Medina', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Yanbu', 'is_top' => false, 'sort_order' => 2],
                ]);
            }

            if ($easternProvince) {
                $this->createCities($sa->id, $easternProvince->id, [
                    ['name' => 'Dammam', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Khobar', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Jubail', 'is_top' => false, 'sort_order' => 3],
                ]);
            }
        }

        // Pakistan Cities
        $pk = Country::where('iso_code', 'PK')->first();
        if ($pk) {
            $punjab = State::where('country_id', $pk->id)->where('iso_code', 'PB')->first();
            $sindh = State::where('country_id', $pk->id)->where('iso_code', 'SD')->first();
            $khyberPakhtunkhwa = State::where('country_id', $pk->id)->where('iso_code', 'KP')->first();
            $balochistan = State::where('country_id', $pk->id)->where('iso_code', 'BA')->first();
            $islamabad = State::where('country_id', $pk->id)->where('iso_code', 'ICT')->first();

            if ($punjab) {
                $this->createCities($pk->id, $punjab->id, [
                    ['name' => 'Lahore', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Faisalabad', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Rawalpindi', 'is_top' => false, 'sort_order' => 3],
                    ['name' => 'Multan', 'is_top' => false, 'sort_order' => 4],
                    ['name' => 'Gujranwala', 'is_top' => false, 'sort_order' => 5],
                ]);
            }

            if ($sindh) {
                $this->createCities($pk->id, $sindh->id, [
                    ['name' => 'Karachi', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Hyderabad', 'is_top' => false, 'sort_order' => 2],
                    ['name' => 'Sukkur', 'is_top' => false, 'sort_order' => 3],
                ]);
            }

            if ($khyberPakhtunkhwa) {
                $this->createCities($pk->id, $khyberPakhtunkhwa->id, [
                    ['name' => 'Peshawar', 'is_top' => false, 'sort_order' => 1],
                    ['name' => 'Mardan', 'is_top' => false, 'sort_order' => 2],
                ]);
            }

            if ($balochistan) {
                $this->createCities($pk->id, $balochistan->id, [
                    ['name' => 'Quetta', 'is_top' => false, 'sort_order' => 1],
                ]);
            }

            if ($islamabad) {
                $this->createCities($pk->id, $islamabad->id, [
                    ['name' => 'Islamabad', 'is_top' => false, 'sort_order' => 1],
                ]);
            }
        }
    }

    private function createCities($countryId, $stateId, $cities)
    {
        foreach ($cities as $city) {
            City::create([
                'country_id' => $countryId,
                'state_id' => $stateId,
                'name' => $city['name'],
                'slug' => Str::slug($city['name']),
                'is_top' => $city['is_top'],
                'sort_order' => $city['sort_order'],
            ]);
        }
    }
}
