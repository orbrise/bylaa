<?php

namespace App\Services;

use App\Helpers\SettingsHelper;
use App\Models\Category;
use App\Models\City;
use App\Models\CityArea;
use App\Models\Country;
use App\Models\State;
use Illuminate\Support\Facades\Cache;

/**
 * Central cache for public web payloads (categories + locations).
 */
class CacheService
{
    public const KEY_CATEGORY_TREE = 'public.categories.tree';

    public const KEY_CATEGORY_HEADER = 'public.categories.header';

    public const KEY_CATEGORY_LISTING_SIDEBAR = 'public.categories.listing_sidebar';

    public const KEY_CATEGORY_PAGE_VERSION = 'public.categories.pages.version';

    public const KEY_CATEGORY_PAGE_PREFIX = 'public.category.page.';

    public const KEY_LOCATION_VERSION = 'public.locations.version';

    private const PREFIX_LOCATION_WEB = 'public.locations.web.';

    private const PREFIX_LOCATION_SECTION = 'public.locations.section.';

    private const PREFIX_LOCATION_TREE = 'public.locations.tree.';

    private const PREFIX_LOCATION_CATEGORY_POPULAR = 'public.locations.category_popular.';

    /**
     * @return list<array<string, mixed>>
     */
    public function getTree(): array
    {
        return Cache::remember(
            self::KEY_CATEGORY_TREE,
            now()->addSeconds($this->publicWebTtlSeconds()),
            fn (): array => $this->buildTreePayload(),
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getHeaderCategories(): array
    {
        return Cache::remember(
            self::KEY_CATEGORY_HEADER,
            now()->addSeconds($this->publicWebTtlSeconds()),
            fn (): array => $this->buildHeaderPayload(),
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getListingSidebarCategories(): array
    {
        return Cache::remember(
            self::KEY_CATEGORY_LISTING_SIDEBAR,
            now()->addSeconds($this->publicWebTtlSeconds()),
            fn (): array => $this->buildListingSidebarPayload(),
        );
    }

    /**
     * @param  \Closure(): array{subcategory_style: string, subcategories: array<int, mixed>, category: array<string, mixed>}  $builder
     * @return array{subcategory_style: string, subcategories: array<int, mixed>, category: array<string, mixed>}
     */
    public function rememberParentCategoryPage(string $slug, \Closure $builder): array
    {
        $version = (int) Cache::get(self::KEY_CATEGORY_PAGE_VERSION, 1);
        $key = self::KEY_CATEGORY_PAGE_PREFIX.$version.'.'.$slug;

        return Cache::remember(
            $key,
            now()->addSeconds($this->publicWebTtlSeconds()),
            $builder
        );
    }

    public function forgetCategoryCaches(): void
    {
        Cache::forget(self::KEY_CATEGORY_TREE);
        Cache::forget(self::KEY_CATEGORY_HEADER);
        Cache::forget(self::KEY_CATEGORY_LISTING_SIDEBAR);
        $this->bumpParentCategoryPagesVersion();
    }

    public function bumpParentCategoryPagesVersion(): void
    {
        $next = (int) Cache::get(self::KEY_CATEGORY_PAGE_VERSION, 1) + 1;
        Cache::forever(self::KEY_CATEGORY_PAGE_VERSION, $next);
    }

    /**
     * @return array{topStates: array<int, mixed>, topCities: array<int, mixed>, popularCities: array<int, mixed>, footerTopCities: array<int, mixed>}
     */
    public function getWebLocations(): array
    {
        $v = $this->locationVersion();

        return Cache::remember(
            self::PREFIX_LOCATION_WEB.$v,
            now()->addSeconds($this->publicWebTtlSeconds()),
            fn (): array => $this->buildWebLocationsPayload(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function getLocationsSectionPayload(): array
    {
        $country = $this->resolveDefaultCountry();
        if (! $country) {
            return [
                'topLocations' => [],
                'otherPopularLocations' => [],
                'topCityAreas' => [],
                'allCityAreas' => [],
                'alphabetLocations' => [],
            ];
        }

        $v = $this->locationVersion();

        return Cache::remember(
            self::PREFIX_LOCATION_SECTION.$v.'.'.$country->id,
            now()->addSeconds($this->publicWebTtlSeconds()),
            fn (): array => $this->buildLocationsSectionPayload($country),
        );
    }

    /**
     * @return array{locationTree: array<int, mixed>}
     */
    public function getLocationsTreePayload(): array
    {
        $country = $this->resolveDefaultCountry();
        if (! $country) {
            return ['locationTree' => []];
        }

        $v = $this->locationVersion();

        return Cache::remember(
            self::PREFIX_LOCATION_TREE.$v.'.'.$country->id,
            now()->addSeconds($this->publicWebTtlSeconds()),
            fn (): array => ['locationTree' => $this->buildLocationTree($country)],
        );
    }

    /**
     * @return list<array{id: int, name: string, slug: string}>
     */
    public function getCategoryPopularLocations(): array
    {
        $v = $this->locationVersion();

        return Cache::remember(
            self::PREFIX_LOCATION_CATEGORY_POPULAR.$v,
            now()->addSeconds($this->publicWebTtlSeconds()),
            fn (): array => City::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'slug'])
                ->map(fn (City $city) => [
                    'id' => $city->id,
                    'name' => $city->name,
                    'slug' => $city->slug,
                ])
                ->values()
                ->all(),
        );
    }

    public function forgetLocationCaches(): void
    {
        $next = (int) Cache::get(self::KEY_LOCATION_VERSION, 1) + 1;
        Cache::forever(self::KEY_LOCATION_VERSION, $next);
    }

    private function publicWebTtlSeconds(): int
    {
        return max(1, (int) config('cache.public_web_ttl_seconds', 86400));
    }

    private function locationVersion(): int
    {
        return (int) Cache::get(self::KEY_LOCATION_VERSION, 1);
    }

    private function resolveDefaultCountry(): ?Country
    {
        $id = SettingsHelper::get('country_id') ?? config('app.default_country_id');
        if ($id) {
            return Country::find((int) $id);
        }

        return Country::query()->orderBy('sort_order')->orderBy('name')->first();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildTreePayload(): array
    {
        return Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['activeChildren' => function ($query) {
                $query->orderBy('sort_order')->with(['activeChildren' => function ($q) {
                    $q->orderBy('sort_order');
                }]);
            }])
            ->orderBy('sort_order')
            ->get()
            ->map(function (Category $category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'slug_for_url' => $category->slug,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'children' => $category->activeChildren->map(function (Category $child) use ($category) {
                        $childDirectSlug = str_starts_with($child->slug, $category->slug.'-')
                            ? substr($child->slug, strlen($category->slug) + 1)
                            : $child->slug;

                        return [
                            'id' => $child->id,
                            'name' => $child->name,
                            'slug' => $child->slug,
                            'slug_for_url' => $childDirectSlug,
                            'icon' => $child->icon,
                            'color' => $child->color,
                            'children' => $child->activeChildren->map(function (Category $grandchild) use ($child) {
                                $grandchildDirectSlug = str_starts_with($grandchild->slug, $child->slug.'-')
                                    ? substr($grandchild->slug, strlen($child->slug) + 1)
                                    : $grandchild->slug;

                                return [
                                    'id' => $grandchild->id,
                                    'name' => $grandchild->name,
                                    'slug' => $grandchild->slug,
                                    'slug_for_url' => $grandchildDirectSlug,
                                    'icon' => $grandchild->icon,
                                    'color' => $grandchild->color,
                                    'children' => [],
                                ];
                            })->values()->all(),
                        ];
                    })->values()->all(),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildHeaderPayload(): array
    {
        return Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'icon', 'color'])
            ->unique(fn ($category) => mb_strtolower(trim((string) $category->name)))
            ->values()
            ->take(12)
            ->toArray();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildListingSidebarPayload(): array
    {
        return Category::whereNull('parent_id')
            ->where('is_active', true)
            ->with(['activeChildren' => function ($query) {
                $query->orderBy('sort_order')
                    ->with(['activeChildren' => fn ($q) => $q->orderBy('sort_order')]);
            }])
            ->orderBy('sort_order')
            ->get()
            ->map(function (Category $category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'icon' => $category->icon,
                    'color' => $category->color,
                    'children' => $category->activeChildren->map(fn (Category $child) => [
                        'id' => $child->id,
                        'name' => $child->name,
                        'slug' => $child->slug,
                        'icon' => $child->icon,
                        'color' => $child->color,
                        'children' => $child->activeChildren->map(fn (Category $grandchild) => [
                            'id' => $grandchild->id,
                            'name' => $grandchild->name,
                            'slug' => $grandchild->slug,
                            'icon' => $grandchild->icon,
                            'color' => $grandchild->color,
                            'children' => [],
                        ])->values()->all(),
                    ])->values()->all(),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array{topStates: array<int, mixed>, topCities: array<int, mixed>, popularCities: array<int, mixed>, footerTopCities: array<int, mixed>}
     */
    private function buildWebLocationsPayload(): array
    {
        $topStates = State::query()
            ->orderByRaw('is_top DESC, sort_order ASC')
            ->orderBy('name')
            ->limit(15)
            ->get(['id', 'name', 'slug'])
            ->map(fn (State $s) => ['id' => $s->id, 'name' => $s->name, 'slug' => $s->slug])
            ->values()
            ->all();

        $topCities = City::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(25)
            ->get(['id', 'name', 'slug'])
            ->map(fn (City $c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug])
            ->values()
            ->all();

        $popularCities = City::query()
            ->orderBy('name')
            ->limit(200)
            ->get(['id', 'name', 'slug'])
            ->map(fn (City $c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug])
            ->values()
            ->all();

        $defaultCountryId = SettingsHelper::get('country_id') ?? config('app.default_country_id');
        if (! $defaultCountryId && ($first = Country::query()->orderBy('sort_order')->orderBy('name')->first())) {
            $defaultCountryId = $first->id;
        }
        $footerTopCities = [];
        if ($defaultCountryId) {
            $footerTopCities = City::query()
                ->where('country_id', (int) $defaultCountryId)
                ->orderByRaw('is_top DESC, sort_order ASC')
                ->orderBy('name')
                ->limit(6)
                ->get(['id', 'name', 'slug'])
                ->map(fn (City $c) => ['id' => $c->id, 'name' => $c->name, 'slug' => $c->slug])
                ->values()
                ->all();
        }

        return [
            'topStates' => $topStates,
            'topCities' => $topCities,
            'popularCities' => $popularCities,
            'footerTopCities' => $footerTopCities,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildLocationsSectionPayload(Country $country): array
    {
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

        return [
            'topLocations' => $topStates->map(fn (State $s) => ['name' => $s->name, 'slug' => $s->slug])->values()->all(),
            'otherPopularLocations' => $topCities->map(fn (City $c) => ['name' => $c->name, 'slug' => $c->slug])->values()->all(),
            'topCityAreas' => $topCityAreas,
            'allCityAreas' => $allCityAreas,
            'alphabetLocations' => $alphabetLocations,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildLocationTree(Country $country): array
    {
        $states = State::where('country_id', $country->id)
            ->orderByRaw('is_top DESC, sort_order ASC')
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return $states->map(function (State $state) {
            $cities = City::where('state_id', $state->id)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['id', 'name', 'slug']);
            $citiesArray = $cities->map(function (City $city) {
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
    }
}
