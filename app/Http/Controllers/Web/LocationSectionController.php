<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Helpers\SettingsHelper;
use App\Models\City;
use App\Models\CityArea;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\JsonResponse;

class LocationSectionController extends Controller
{
    /**
     * Get locations section data for the default country.
     * Top locations = top states; Popular locations = top cities; Alphabet = all cities by letter.
     */
    public function __invoke(): JsonResponse
    {
        $country = $this->getDefaultCountry();
        if (! $country) {
            return response()->json([
                'topLocations' => [],
                'otherPopularLocations' => [],
                'topCityAreas' => [],
                'allCityAreas' => [],
                'alphabetLocations' => [],
            ]);
        }

        $topStates = State::where('country_id', $country->id)
            ->where('is_top', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $topCities = City::where('country_id', $country->id)
            ->where('is_top', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $allCities = City::where('country_id', $country->id)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $cityAreasQuery = CityArea::whereHas('city', fn ($q) => $q->where('country_id', $country->id))
            ->with('city:id,name,slug')
            ->orderBy('sort_order')
            ->orderBy('name');

        $topCityAreas = (clone $cityAreasQuery)
            ->where('is_popular', true)
            ->get(['id', 'name', 'slug', 'city_id'])
            ->map(function (CityArea $area) {
                $city = $area->relationLoaded('city') ? $area->city : null;
                $citySlug = $city ? $city->slug : '';
                $slug = $citySlug !== '' ? $citySlug . '--' . $area->slug : $area->slug;
                return ['name' => $area->name, 'slug' => $slug];
            })
            ->values()
            ->all();

        $allCityAreas = (clone $cityAreasQuery)
            ->get(['id', 'name', 'slug', 'city_id'])
            ->map(function (CityArea $area) {
                $city = $area->relationLoaded('city') ? $area->city : null;
                $citySlug = $city ? $city->slug : '';
                $slug = $citySlug !== '' ? $citySlug . '--' . $area->slug : $area->slug;
                return ['name' => $area->name, 'slug' => $slug];
            })
            ->values()
            ->all();

        $alphabetLocations = [];
        foreach ($allCities as $city) {
            $letter = strtoupper(mb_substr($city->name, 0, 1));
            if (! isset($alphabetLocations[$letter])) {
                $alphabetLocations[$letter] = [];
            }
            $alphabetLocations[$letter][] = [
                'name' => $city->name,
                'slug' => $city->slug,
            ];
        }
        ksort($alphabetLocations);

        return response()->json([
            'topLocations' => $topStates->map(fn ($s) => ['name' => $s->name, 'slug' => $s->slug])->values()->all(),
            'otherPopularLocations' => $topCities->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug])->values()->all(),
            'topCityAreas' => $topCityAreas,
            'allCityAreas' => $allCityAreas,
            'alphabetLocations' => $alphabetLocations,
        ]);
    }

    protected function getDefaultCountry(): ?Country
    {
        $id = SettingsHelper::get('country_id') ?? config('app.default_country_id');
        if ($id) {
            return Country::find((int) $id);
        }

        return Country::orderBy('sort_order')->orderBy('name')->first();
    }
}
