<?php

namespace App\Services;

use App\Models\City;
use App\Models\CityArea;
use App\Models\Country;
use App\Models\State;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AdminLocationService
{
    /**
     * Paginate countries with optional search.
     */
    public function paginateCountries(Request $request): LengthAwarePaginator
    {
        return Country::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('iso_code', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Paginate states for a country with optional search.
     */
    public function paginateStates(Request $request, Country $country): LengthAwarePaginator
    {
        return State::query()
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
    }

    /**
     * Paginate cities for a state with optional search.
     * List is always scoped to the given country and state so only cities under that state are returned.
     */
    public function paginateCities(Request $request, Country $country, State $state): LengthAwarePaginator
    {
        $this->ensureStateBelongsToCountry($state, $country);

        return City::query()
            ->where('country_id', $country->id)
            ->where('state_id', $state->id)
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('iso_code', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Paginate city areas for a city with optional search.
     */
    public function paginateCityAreas(Request $request, City $city): LengthAwarePaginator
    {
        return CityArea::query()
            ->where('city_id', $city->id)
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Create a country.
     */
    public function createCountry(array $data): Country
    {
        return Country::create([
            'name' => $data['name'],
            'iso_code' => $data['iso_code'] ?? null,
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'is_top' => $data['is_top'] ?? false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
    }

    /**
     * Update a country.
     */
    public function updateCountry(Country $country, array $data): Country
    {
        $country->update([
            'name' => $data['name'],
            'iso_code' => $data['iso_code'] ?? null,
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'is_top' => $data['is_top'] ?? false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return $country;
    }

    /**
     * Create a state.
     */
    public function createState(Country $country, array $data): State
    {
        $this->validateStateSlugUnique($country, $data['slug'] ?? null);

        return State::create([
            'country_id' => $country->id,
            'name' => $data['name'],
            'iso_code' => $data['iso_code'] ?? null,
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'is_top' => $data['is_top'] ?? false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
    }

    /**
     * Update a state.
     */
    public function updateState(State $state, Country $country, array $data): State
    {
        $this->ensureStateBelongsToCountry($state, $country);
        $this->validateStateSlugUnique($country, $data['slug'] ?? null, $state->id);

        $state->update([
            'name' => $data['name'],
            'iso_code' => $data['iso_code'] ?? null,
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'is_top' => $data['is_top'] ?? false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return $state;
    }

    /**
     * Create a city.
     */
    public function createCity(Country $country, State $state, array $data): City
    {
        $this->ensureStateBelongsToCountry($state, $country);
        $this->validateCitySlugUnique($country, $state, $data['slug'] ?? null);

        return City::create([
            'country_id' => $country->id,
            'state_id' => $state->id,
            'name' => $data['name'],
            'iso_code' => $data['iso_code'] ?? null,
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'is_top' => $data['is_top'] ?? false,
            'is_popular' => $data['is_popular'] ?? false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
    }

    /**
     * Update a city.
     */
    public function updateCity(City $city, Country $country, State $state, array $data): City
    {
        $this->ensureCityBelongsToStateAndCountry($city, $state, $country);
        $this->validateCitySlugUnique($country, $state, $data['slug'] ?? null, $city->id);

        $city->update([
            'name' => $data['name'],
            'iso_code' => $data['iso_code'] ?? null,
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'is_top' => $data['is_top'] ?? false,
            'is_popular' => $data['is_popular'] ?? false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return $city;
    }

    /**
     * Create a city area.
     */
    public function createCityArea(City $city, array $data): CityArea
    {
        $this->validateCityAreaSlugUnique($city, $data['slug'] ?? null);

        return CityArea::create([
            'city_id' => $city->id,
            'name' => $data['name'],
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'is_popular' => $data['is_popular'] ?? false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);
    }

    /**
     * Update a city area.
     */
    public function updateCityArea(CityArea $cityArea, City $city, array $data): CityArea
    {
        $this->validateCityAreaBelongsToCity($cityArea, $city);
        $this->validateCityAreaSlugUnique($city, $data['slug'] ?? null, $cityArea->id);

        $cityArea->update([
            'name' => $data['name'],
            'slug' => $data['slug'] ?: Str::slug($data['name']),
            'is_popular' => $data['is_popular'] ?? false,
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return $cityArea;
    }

    /**
     * Import cities and city areas from CSV.
     * Expected format: city_name,city_area (or city_name only for city without areas)
     */
    public function importCitiesFromCsv(Country $country, State $state, $file): array
    {
        $this->ensureStateBelongsToCountry($state, $country);

        $content = file_get_contents($file->getRealPath());
        $lines = array_filter(array_map('trim', explode("\n", $content)));
        // Skip optional header row (e.g. "city_name,city_area" or "City,Area")
        $firstLine = strtolower($lines[0] ?? '');
        if (str_contains($firstLine, 'city') && (str_contains($firstLine, 'area') || str_contains($firstLine, 'name'))) {
            array_shift($lines);
        }
        $imported = 0;
        $errors = [];

        foreach ($lines as $lineNum => $line) {
            $lineNumber = $lineNum + 2; // 1-based + header
            $parts = str_getcsv($line);
            if (count($parts) < 1) {
                continue;
            }

            $cityName = trim($parts[0] ?? '');
            $areaName = trim($parts[1] ?? '');

            if (empty($cityName)) {
                continue;
            }

            try {
                $city = City::firstOrCreate(
                    [
                        'country_id' => $country->id,
                        'state_id' => $state->id,
                        'slug' => Str::slug($cityName),
                    ],
                    [
                        'name' => $cityName,
                        'sort_order' => 0,
                        'is_top' => false,
                        'is_popular' => false,
                    ]
                );

                if (! empty($areaName)) {
                    CityArea::firstOrCreate(
                        [
                            'city_id' => $city->id,
                            'slug' => Str::slug($areaName),
                        ],
                        [
                            'name' => $areaName,
                            'sort_order' => 0,
                            'is_popular' => false,
                        ]
                    );
                }

                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Line {$lineNumber}: {$e->getMessage()}";
            }
        }

        return ['imported' => $imported, 'errors' => $errors];
    }

    /**
     * Validate country data.
     */
    public function validateCountry(array $data, ?int $excludeId = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:2', 'unique:countries,iso_code,' . ($excludeId ?? 'NULL')],
            'slug' => ['required', 'string', 'max:255', 'unique:countries,slug,' . ($excludeId ?? 'NULL')],
            'is_top' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];

        return Validator::make($data, $rules)->validate();
    }

    /**
     * Validate state data.
     */
    public function validateState(array $data): array
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:10'],
            'slug' => ['required', 'string', 'max:255'],
            'is_top' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ])->validate();
    }

    /**
     * Validate city data.
     */
    public function validateCity(array $data): array
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'iso_code' => ['nullable', 'string', 'max:10'],
            'slug' => ['required', 'string', 'max:255'],
            'is_top' => ['boolean'],
            'is_popular' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ])->validate();
    }

    /**
     * Validate city area data.
     */
    public function validateCityArea(array $data): array
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'is_popular' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ])->validate();
    }

    /**
     * Ensure state belongs to country.
     */
    protected function ensureStateBelongsToCountry(State $state, Country $country): void
    {
        if ($state->country_id != $country->id) {
            abort(404, 'State does not belong to this country.');
        }
    }

    /**
     * Ensure city belongs to state and country.
     */
    protected function ensureCityBelongsToStateAndCountry(City $city, State $state, Country $country): void
    {
        if ($city->state_id != $state->id || $city->country_id != $country->id) {
            abort(404, 'City does not belong to this state or country.');
        }
    }

    /**
     * Ensure city area belongs to city.
     */
    protected function validateCityAreaBelongsToCity(CityArea $cityArea, City $city): void
    {
        if ($cityArea->city_id != $city->id) {
            abort(404, 'City area does not belong to this city.');
        }
    }

    /**
     * Validate state slug is unique within country.
     */
    protected function validateStateSlugUnique(Country $country, ?string $slug, ?int $excludeStateId = null): void
    {
        if (empty($slug)) {
            return;
        }
        $query = State::where('country_id', $country->id)->where('slug', $slug);
        if ($excludeStateId) {
            $query->where('id', '!=', $excludeStateId);
        }
        if ($query->exists()) {
            throw ValidationException::withMessages(['slug' => ['A state with this slug already exists in this country.']]);
        }
    }

    /**
     * Validate city slug is unique within state.
     */
    protected function validateCitySlugUnique(Country $country, State $state, ?string $slug, ?int $excludeCityId = null): void
    {
        if (empty($slug)) {
            return;
        }
        $query = City::where('state_id', $state->id)
            ->where('country_id', $country->id)
            ->where('slug', $slug);
        if ($excludeCityId) {
            $query->where('id', '!=', $excludeCityId);
        }
        if ($query->exists()) {
            throw ValidationException::withMessages(['slug' => ['A city with this slug already exists in this state.']]);
        }
    }

    /**
     * Validate city area slug is unique within city.
     */
    protected function validateCityAreaSlugUnique(City $city, ?string $slug, ?int $excludeAreaId = null): void
    {
        if (empty($slug)) {
            return;
        }
        $query = CityArea::where('city_id', $city->id)->where('slug', $slug);
        if ($excludeAreaId) {
            $query->where('id', '!=', $excludeAreaId);
        }
        if ($query->exists()) {
            throw ValidationException::withMessages(['slug' => ['An area with this slug already exists in this city.']]);
        }
    }

    /**
     * Get all countries for dropdowns.
     */
    public function getCountriesForSelect(): \Illuminate\Database\Eloquent\Collection
    {
        return Country::orderBy('name')->get(['id', 'name']);
    }

    /**
     * Get states for a country for dropdowns.
     */
    public function getStatesForSelect(Country $country): \Illuminate\Database\Eloquent\Collection
    {
        return State::where('country_id', $country->id)->orderBy('name')->get(['id', 'name']);
    }

    /**
     * Get cities for a state for dropdowns.
     */
    public function getCitiesForSelect(Country $country, State $state): \Illuminate\Database\Eloquent\Collection
    {
        $this->ensureStateBelongsToCountry($state, $country);

        return City::where('state_id', $state->id)
            ->where('country_id', $country->id)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * Get all cities for a country (for city areas manage page).
     */
    public function getCitiesByCountry(Country $country): \Illuminate\Database\Eloquent\Collection
    {
        return City::where('country_id', $country->id)
            ->orderBy('name')
            ->get(['id', 'name', 'state_id', 'country_id']);
    }

    /**
     * Get all areas for a city (no pagination, for bulk edit).
     */
    public function getAreasByCity(City $city): \Illuminate\Database\Eloquent\Collection
    {
        return CityArea::where('city_id', $city->id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Import city areas from CSV. User selects city first.
     * CSV format: area_name or area_name,slug (one per line).
     */
    public function importCityAreasFromCsv(City $city, $file): array
    {
        $content = file_get_contents($file->getRealPath());
        $lines = array_filter(array_map('trim', explode("\n", $content)));
        $imported = 0;
        $errors = [];

        foreach ($lines as $lineNum => $line) {
            $lineNumber = $lineNum + 1;
            $parts = str_getcsv($line);
            if (count($parts) < 1) {
                continue;
            }

            $areaName = trim($parts[0] ?? '');
            $slug = isset($parts[1]) ? trim($parts[1]) : Str::slug($areaName);

            if (empty($areaName)) {
                continue;
            }

            try {
                $slugValue = $slug ?: Str::slug($areaName);
                CityArea::firstOrCreate(
                    [
                        'city_id' => $city->id,
                        'slug' => $slugValue,
                    ],
                    [
                        'name' => $areaName,
                        'slug' => $slugValue,
                        'sort_order' => 0,
                        'is_popular' => false,
                    ]
                );
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Line {$lineNumber}: {$e->getMessage()}";
            }
        }

        return ['imported' => $imported, 'errors' => $errors];
    }
}
