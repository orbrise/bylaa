<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\SettingsHelper;
use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\CityArea;
use App\Models\Country;
use App\Models\State;
use App\Services\AdminLocationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminLocationController extends Controller
{
    public function __construct(
        protected AdminLocationService $locationService
    ) {}

    /**
     * Display countries listing.
     */
    public function countriesIndex(Request $request): Response
    {
        $countries = $this->locationService->paginateCountries($request);

        return Inertia::render('admin/Locations/Countries/Index', [
            'countries' => $countries,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show form to create a country.
     */
    public function createCountry(): Response
    {
        return Inertia::render('admin/Locations/Countries/Create');
    }

    /**
     * Store a newly created country.
     */
    public function storeCountry(Request $request)
    {
        $validated = $this->locationService->validateCountry($request->all());
        $this->locationService->createCountry($validated);

        return redirect()->route('admin.locations.countries.index')
            ->with('success', 'Country created successfully.');
    }

    /**
     * Show form to edit a country.
     */
    public function editCountry(Country $country): Response
    {
        return Inertia::render('admin/Locations/Countries/Edit', [
            'country' => $country,
        ]);
    }

    /**
     * Update the specified country.
     */
    public function updateCountry(Request $request, Country $country)
    {
        $validated = $this->locationService->validateCountry($request->all(), $country->id);
        $this->locationService->updateCountry($country, $validated);

        return redirect()->route('admin.locations.countries.index')
            ->with('success', 'Country updated successfully.');
    }

    /**
     * Toggle country is_top from list.
     */
    public function toggleCountryTop(Request $request, Country $country)
    {
        $validated = $request->validate(['is_top' => 'required|boolean']);
        $country->update(['is_top' => $validated['is_top']]);

        return redirect()->back()->with('success', $validated['is_top'] ? 'Country set as top.' : 'Country unset from top.');
    }

    /**
     * Display states listing for a country.
     */
    public function statesIndex(Request $request, Country $country): Response
    {
        $states = $this->locationService->paginateStates($request, $country);

        return Inertia::render('admin/Locations/States/Index', [
            'country' => $country,
            'states' => $states,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * States hub - select country to manage states.
     */
    public function statesHub(): Response
    {
        $countries = $this->locationService->getCountriesForSelect();

        return Inertia::render('admin/Locations/States/Hub', [
            'countries' => $countries,
        ]);
    }

    /**
     * Show form to create a state.
     */
    public function createState(Country $country): Response
    {
        return Inertia::render('admin/Locations/States/Create', [
            'country' => $country,
        ]);
    }

    /**
     * Store a newly created state.
     */
    public function storeState(Request $request, Country $country)
    {
        $validated = $this->locationService->validateState($request->all());
        try {
            $this->locationService->createState($country, $validated);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('admin.locations.states.index', $country)
            ->with('success', 'State created successfully.');
    }

    /**
     * Show form to edit a state.
     */
    public function editState(Country $country, State $state): Response
    {
        if ($state->country_id != $country->id) {
            abort(404);
        }

        return Inertia::render('admin/Locations/States/Edit', [
            'country' => $country,
            'state' => $state,
        ]);
    }

    /**
     * Update the specified state.
     */
    public function updateState(Request $request, Country $country, State $state)
    {
        try {
            $this->locationService->updateState($state, $country, $this->locationService->validateState($request->all()));
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('admin.locations.states.index', $country)
            ->with('success', 'State updated successfully.');
    }

    /**
     * Toggle state is_top from list.
     */
    public function toggleStateTop(Request $request, Country $country, State $state)
    {
        if ($state->country_id != $country->id) {
            abort(404);
        }
        $validated = $request->validate(['is_top' => 'required|boolean']);
        $state->update(['is_top' => $validated['is_top']]);

        return redirect()->back()->with('success', $validated['is_top'] ? 'State set as top.' : 'State unset from top.');
    }

    /**
     * Display cities listing for a state.
     */
    public function citiesIndex(Request $request, Country $country, State $state): Response
    {
        if ($state->country_id != $country->id) {
            abort(404);
        }

        $cities = $this->locationService->paginateCities($request, $country, $state);

        return Inertia::render('admin/Locations/Cities/Index', [
            'country' => $country,
            'state' => $state,
            'cities' => $cities,
            'countries' => $this->locationService->getCountriesForSelect(),
            'states' => $this->locationService->getStatesForSelect($country),
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Cities hub - select country and state to manage cities.
     */
    public function citiesHub(Request $request): Response
    {
        $countries = $this->locationService->getCountriesForSelect();
        $countryId = $request->get('country_id');
        $states = collect();

        if ($countryId) {
            $country = Country::find($countryId);
            if ($country) {
                $states = $this->locationService->getStatesForSelect($country);
            }
        }

        return Inertia::render('admin/Locations/Cities/Hub', [
            'countries' => $countries,
            'states' => $states,
            'selectedCountryId' => $countryId,
        ]);
    }

    /**
     * Show form to create a city.
     */
    public function createCity(Country $country, State $state): Response
    {
        if ($state->country_id != $country->id) {
            abort(404);
        }

        return Inertia::render('admin/Locations/Cities/Create', [
            'country' => $country,
            'state' => $state,
        ]);
    }

    /**
     * Store a newly created city.
     */
    public function storeCity(Request $request, Country $country, State $state)
    {
        $validated = $this->locationService->validateCity($request->all());
        try {
            $this->locationService->createCity($country, $state, $validated);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('admin.locations.cities.index', [$country, $state])
            ->with('success', 'City created successfully.');
    }

    /**
     * Import cities from CSV.
     */
    public function importCities(Request $request, Country $country, State $state)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $result = $this->locationService->importCitiesFromCsv($country, $state, $request->file('file'));

        $message = "Imported {$result['imported']} records successfully.";
        if (count($result['errors']) > 0) {
            $message .= ' ' . count($result['errors']) . ' errors occurred.';
        }

        return redirect()->route('admin.locations.cities.index', [$country, $state])
            ->with('success', $message)
            ->with('import_errors', $result['errors']);
    }

    /**
     * Show form to edit a city.
     */
    public function editCity(Country $country, State $state, City $city): Response
    {
        if ($city->state_id != $state->id || $city->country_id != $country->id) {
            abort(404);
        }

        return Inertia::render('admin/Locations/Cities/Edit', [
            'country' => $country,
            'state' => $state,
            'city' => $city,
        ]);
    }

    /**
     * Update the specified city.
     */
    public function updateCity(Request $request, Country $country, State $state, City $city)
    {
        $validated = $this->locationService->validateCity($request->all());
        try {
            $this->locationService->updateCity($city, $country, $state, $validated);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('admin.locations.cities.index', [$country, $state])
            ->with('success', 'City updated successfully.');
    }

    /**
     * Toggle city is_top from list.
     */
    public function toggleCityTop(Request $request, Country $country, State $state, City $city)
    {

        if ($city->state_id != $state->id || $city->country_id != $country->id) {
            abort(404);
        }
        $validated = $request->validate(['is_top' => 'required|boolean']);
        $city->update(['is_top' => $validated['is_top']]);

        return redirect()->back()->with('success', $validated['is_top'] ? 'City set as top.' : 'City unset from top.');
    }

    /**
     * Toggle city is_popular from list.
     */
    public function toggleCityPopular(Request $request, Country $country, State $state, City $city)
    {
        if ($city->state_id != $state->id || $city->country_id != $country->id) {
            abort(404);
        }
        $validated = $request->validate(['is_popular' => 'required|boolean']);
        $city->update(['is_popular' => $validated['is_popular']]);

        return redirect()->back()->with('success', $validated['is_popular'] ? 'City set as popular.' : 'City unset from popular.');
    }

    /**
     * Display city areas for a city.
     */
    public function cityAreasIndex(Request $request, Country $country, State $state, City $city): Response
    {
        if ($city->state_id != $state->id || $city->country_id != $country->id) {
            abort(404);
        }

        $cityAreas = $this->locationService->paginateCityAreas($request, $city);

        return Inertia::render('admin/Locations/CityAreas/Index', [
            'country' => $country,
            'state' => $state,
            'city' => $city,
            'cityAreas' => $cityAreas,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show form to create a city area.
     */
    public function createCityArea(Country $country, State $state, City $city): Response
    {
        if ($city->state_id != $state->id || $city->country_id != $country->id) {
            abort(404);
        }

        return Inertia::render('admin/Locations/CityAreas/Create', [
            'country' => $country,
            'state' => $state,
            'city' => $city,
        ]);
    }

    /**
     * Store a newly created city area.
     */
    public function storeCityArea(Request $request, Country $country, State $state, City $city)
    {
        $validated = $this->locationService->validateCityArea($request->all());
        try {
            $this->locationService->createCityArea($city, $validated);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('admin.locations.city-areas.index', [$country, $state, $city])
            ->with('success', 'City area created successfully.');
    }

    /**
     * Show form to edit a city area.
     */
    public function editCityArea(Country $country, State $state, City $city, CityArea $cityArea): Response
    {
        if ($cityArea->city_id != $city->id) {
            abort(404);
        }

        return Inertia::render('admin/Locations/CityAreas/Edit', [
            'country' => $country,
            'state' => $state,
            'city' => $city,
            'cityArea' => $cityArea,
        ]);
    }

    /**
     * Update the specified city area.
     */
    public function updateCityArea(Request $request, Country $country, State $state, City $city, CityArea $cityArea)
    {
        $validated = $this->locationService->validateCityArea($request->all());
        try {
            $this->locationService->updateCityArea($cityArea, $city, $validated);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('admin.locations.city-areas.index', [$country, $state, $city])
            ->with('success', 'City area updated successfully.');
    }

    /**
     * Toggle city area is_popular from list.
     */
    public function toggleCityAreaPopular(Request $request, Country $country, State $state, City $city, CityArea $cityArea)
    {
        if ($cityArea->city_id != $city->id) {
            abort(404);
        }
        $validated = $request->validate(['is_popular' => 'required|boolean']);
        $cityArea->update(['is_popular' => $validated['is_popular']]);

        return redirect()->back()->with('success', $validated['is_popular'] ? 'Area set as popular.' : 'Area unset from popular.');
    }

    /**
     * Remove the specified country.
     */
    public function destroyCountry(Country $country)
    {
        $country->delete();

        return redirect()->route('admin.locations.countries.index')
            ->with('success', 'Country deleted successfully.');
    }

    /**
     * Remove the specified state.
     */
    public function destroyState(Country $country, State $state)
    {
        if ($state->country_id != $country->id) {
            abort(404);
        }

        $state->delete();

        return redirect()->route('admin.locations.states.index', $country)
            ->with('success', 'State deleted successfully.');
    }

    /**
     * Remove the specified city.
     */
    public function destroyCity(Country $country, State $state, City $city)
    {
        if ($city->state_id != $state->id || $city->country_id != $country->id) {
            abort(404);
        }

        $city->delete();

        return redirect()->route('admin.locations.cities.index', [$country, $state])
            ->with('success', 'City deleted successfully.');
    }

    /**
     * Remove the specified city area.
     */
    public function destroyCityArea(Country $country, State $state, City $city, CityArea $cityArea)
    {
        if ($cityArea->city_id != $city->id) {
            abort(404);
        }

        $cityArea->delete();

        return redirect()->route('admin.locations.city-areas.index', [$country, $state, $city])
            ->with('success', 'City area deleted successfully.');
    }

    /**
     * City Areas Manage - hub page (import, add single, search & edit).
     */
    public function cityAreasManage(): Response
    {
        $defaultCountry = $this->getDefaultCountry();
        $cities = $defaultCountry
            ? $this->locationService->getCitiesByCountry($defaultCountry)
            : collect();

        return Inertia::render('admin/Locations/CityAreas/Manage', [
            'defaultCountry' => $defaultCountry,
            'cities' => $cities,
        ]);
    }

    /**
     * Import city areas from CSV.
     */
    public function importCityAreas(Request $request)
    {
        $request->validate([
            'city_id' => ['required', 'exists:cities,id'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $city = City::findOrFail($request->city_id);
        $result = $this->locationService->importCityAreasFromCsv($city, $request->file('file'));

        $message = "Imported {$result['imported']} areas successfully.";
        if (count($result['errors']) > 0) {
            $message .= ' ' . count($result['errors']) . ' errors occurred.';
        }

        return back()->with('success', $message)->with('import_errors', $result['errors']);
    }

    /**
     * Store a single city area (from manage page).
     */
    public function storeSingleCityArea(Request $request)
    {
        $request->validate([
            'city_id' => ['required', 'exists:cities,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $city = City::findOrFail($request->city_id);
        $slug = \Illuminate\Support\Str::slug($request->name);
        $this->locationService->createCityArea($city, [
            'name' => $request->name,
            'slug' => $slug,
            'is_popular' => false,
            'sort_order' => 0,
        ]);

        return back()->with('success', 'Area added successfully.');
    }

    /**
     * Get areas for a city (for search/edit section).
     */
    public function searchCityAreas(Request $request)
    {
        $request->validate(['city_id' => ['required', 'exists:cities,id']]);
        $city = City::with('state', 'country')->findOrFail($request->city_id);
        $areas = $this->locationService->getAreasByCity($city);

        return response()->json(['areas' => $areas, 'city' => $city]);
    }

    /**
     * Update a city area (from manage page - simplified route).
     */
    public function updateCityAreaManage(Request $request, CityArea $cityArea)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_popular' => ['nullable', 'boolean'],
        ]);

        $city = $cityArea->city;
        $slug = \Illuminate\Support\Str::slug($request->name);
        $isPopular = $request->has('is_popular') ? (bool) $request->is_popular : $cityArea->is_popular;
        try {
            $this->locationService->updateCityArea($cityArea, $city, [
                'name' => $request->name,
                'slug' => $slug,
                'is_popular' => $isPopular,
                'sort_order' => $cityArea->sort_order,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Delete a city area (from manage page - simplified route).
     */
    public function destroyCityAreaManage(CityArea $cityArea)
    {
        $cityArea->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Download sample CSV for city areas import.
     */
    public function downloadCityAreasSample()
    {
        $content = "area_name,slug\nLahore,lahore\nRahim Yar Khan,rahim-yar-khan\n";
        $filename = 'city_areas_import_sample.csv';

        return response($content, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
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
