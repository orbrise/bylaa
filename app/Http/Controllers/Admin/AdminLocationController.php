<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AdminLocationController extends Controller
{
    /**
     * Display countries listing.
     */
    public function countriesIndex(Request $request): Response
    {
        $countries = Country::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('iso_code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Locations/Countries/Index', [
            'countries' => $countries,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Display states listing for a country.
     */
    public function statesIndex(Request $request, Country $country): Response
    {
        $states = State::query()
            ->where('country_id', $country->id)
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('iso_code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Locations/States/Index', [
            'country' => $country,
            'states' => $states,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Display cities listing for a state.
     */
    public function citiesIndex(Request $request, Country $country, State $state): Response
    {
        // Ensure state belongs to country
        if ($state->country_id !== $country->id) {
            abort(404, 'State does not belong to this country.');
        }

        $cities = City::query()
            ->where('state_id', $state->id)
            ->where('country_id', $country->id)
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('iso_code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Locations/Cities/Index', [
            'country' => $country,
            'state' => $state,
            'cities' => $cities,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Store a newly created country.
     */
    public function storeCountry(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:2', 'unique:countries,iso_code'],
            'slug' => ['required', 'string', 'max:255', 'unique:countries,slug'],
            'is_top' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Country::create([
            'name' => $validated['name'],
            'iso_code' => $validated['iso_code'] ?? null,
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'is_top' => $validated['is_top'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.locations.countries.index')
            ->with('success', 'Country created successfully.');
    }

    /**
     * Update the specified country.
     */
    public function updateCountry(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:2', 'unique:countries,iso_code,' . $country->id],
            'slug' => ['required', 'string', 'max:255', 'unique:countries,slug,' . $country->id],
            'is_top' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $country->update([
            'name' => $validated['name'],
            'iso_code' => $validated['iso_code'] ?? null,
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'is_top' => $validated['is_top'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.locations.countries.index')
            ->with('success', 'Country updated successfully.');
    }

    /**
     * Store a newly created state.
     */
    public function storeState(Request $request, Country $country)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:10'],
            'slug' => ['required', 'string', 'max:255'],
            'is_top' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Check unique slug within country
        $existingState = State::where('country_id', $country->id)
            ->where('slug', $validated['slug'])
            ->first();

        if ($existingState) {
            return back()->withErrors(['slug' => 'A state with this slug already exists in this country.']);
        }

        State::create([
            'country_id' => $country->id,
            'name' => $validated['name'],
            'iso_code' => $validated['iso_code'] ?? null,
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'is_top' => $validated['is_top'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.locations.states.index', $country)
            ->with('success', 'State created successfully.');
    }

    /**
     * Update the specified state.
     */
    public function updateState(Request $request, Country $country, State $state)
    {
        // Ensure state belongs to country
        if ($state->country_id !== $country->id) {
            abort(404, 'State does not belong to this country.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:10'],
            'slug' => ['required', 'string', 'max:255'],
            'is_top' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Check unique slug within country (excluding current state)
        $existingState = State::where('country_id', $country->id)
            ->where('slug', $validated['slug'])
            ->where('id', '!=', $state->id)
            ->first();

        if ($existingState) {
            return back()->withErrors(['slug' => 'A state with this slug already exists in this country.']);
        }

        $state->update([
            'name' => $validated['name'],
            'iso_code' => $validated['iso_code'] ?? null,
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'is_top' => $validated['is_top'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.locations.states.index', $country)
            ->with('success', 'State updated successfully.');
    }

    /**
     * Store a newly created city.
     */
    public function storeCity(Request $request, Country $country, State $state)
    {
        // Ensure state belongs to country
        if ($state->country_id !== $country->id) {
            abort(404, 'State does not belong to this country.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:10'],
            'slug' => ['required', 'string', 'max:255'],
            'is_top' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Check unique slug within state
        $existingCity = City::where('state_id', $state->id)
            ->where('country_id', $country->id)
            ->where('slug', $validated['slug'])
            ->first();

        if ($existingCity) {
            return back()->withErrors(['slug' => 'A city with this slug already exists in this state.']);
        }

        City::create([
            'country_id' => $country->id,
            'state_id' => $state->id,
            'name' => $validated['name'],
            'iso_code' => $validated['iso_code'] ?? null,
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'is_top' => $validated['is_top'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.locations.cities.index', [$country, $state])
            ->with('success', 'City created successfully.');
    }

    /**
     * Update the specified city.
     */
    public function updateCity(Request $request, Country $country, State $state, City $city)
    {
        // Ensure city belongs to state and country
        if ($city->state_id !== $state->id || $city->country_id !== $country->id) {
            abort(404, 'City does not belong to this state or country.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:10'],
            'slug' => ['required', 'string', 'max:255'],
            'is_top' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        // Check unique slug within state (excluding current city)
        $existingCity = City::where('state_id', $state->id)
            ->where('country_id', $country->id)
            ->where('slug', $validated['slug'])
            ->where('id', '!=', $city->id)
            ->first();

        if ($existingCity) {
            return back()->withErrors(['slug' => 'A city with this slug already exists in this state.']);
        }

        $city->update([
            'name' => $validated['name'],
            'iso_code' => $validated['iso_code'] ?? null,
            'slug' => $validated['slug'] ?: Str::slug($validated['name']),
            'is_top' => $validated['is_top'] ?? false,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.locations.cities.index', [$country, $state])
            ->with('success', 'City updated successfully.');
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
        // Ensure state belongs to country
        if ($state->country_id !== $country->id) {
            abort(404, 'State does not belong to this country.');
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
        // Ensure city belongs to state and country
        if ($city->state_id !== $state->id || $city->country_id !== $country->id) {
            abort(404, 'City does not belong to this state or country.');
        }

        $city->delete();

        return redirect()->route('admin.locations.cities.index', [$country, $state])
            ->with('success', 'City deleted successfully.');
    }
}
