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
            ->orderBy('sort_order')
            ->orderBy('name');

        // Direct slug only (app_url/slug): city area name in URL, no city prefix
        $topCityAreas = (clone $cityAreasQuery)
            ->where('is_popular', true)
            ->get(['id', 'name', 'slug'])
            ->map(fn (CityArea $area) => ['name' => $area->name, 'slug' => $area->slug])
            ->values()
            ->all();

        $allCityAreas = (clone $cityAreasQuery)
            ->get(['id', 'name', 'slug'])
            ->map(fn (CityArea $area) => ['name' => $area->name, 'slug' => $area->slug])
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

    /**
     * Get location tree for default country: states → cities → city areas.
     * Used by LocationList.vue (sidebar) loaded via fetch after page load.
     */
    public function tree(): JsonResponse
    {
        $country = $this->getDefaultCountry();
        if (! $country) {
            return response()->json(['locationTree' => []]);
        }

        $states = State::where('country_id', $country->id)
            ->orderByRaw('is_top DESC, sort_order ASC')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $locationTree = $states->map(function ($state) {
            $cities = City::where('state_id', $state->id)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'slug']);
            $citiesArray = $cities->map(function ($city) {
                $areas = CityArea::where('city_id', $city->id)
                    ->orderBy('sort_order')
                    ->orderBy('name')
                    ->get(['id', 'name', 'slug'])
                    ->map(fn (CityArea $a) => ['id' => $a->id, 'name' => $a->name, 'slug' => $a->slug])
                    ->values()
                    ->all();
                return [
                    'id' => $city->id,
                    'name' => $city->name,
                    'slug' => $city->slug,
                    'areas' => $areas,
                ];
            })->values()->all();
            return [
                'id' => $state->id,
                'name' => $state->name,
                'slug' => $state->slug,
                'cities' => $citiesArray,
            ];
        })->values()->all();

        return response()->json(['locationTree' => $locationTree]);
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
