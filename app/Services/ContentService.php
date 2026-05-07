<?php

namespace App\Services;

use App\Helpers\SettingsHelper;
use App\Models\Category;
use App\Models\City;
use App\Models\CityArea;
use App\Models\Content;
use App\Models\Country;
use App\Models\Page;
use App\Models\State;

class ContentService
{
    /**
     * Supported wildcards: {app.name}, {app.country}, {city}, {state}, {country}, {category}, {sub_categories}
     */
    public const WILDCARDS = [
        '{app.name}',
        '{app.country}',
        '{city}',
        '{state}',
        '{country}',
        '{category}',
        '{sub_categories}',
    ];

    /**
     * Get Page model by slug (from pages table). Use for static website pages (post-ad, my-account, login, etc.).
     */
    public function getPageBySlug(string $slug): ?Page
    {
        return Page::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get page title/meta as array for Vue (Head + optional on-page content).
     * Returns null if no page found.
     *
     * @return array{title: string|null, description: string|null, keywords: string|null}|null
     */
    public function getPagesContentbySlug(string $slug): ?array
    {
        $page = $this->getPageBySlug($slug);

        return $page !== null ? $page->toPageContentArray() : null;
    }

    /**
     * Resolve content for the given page context (category/subcategory/location).
     *
     * - Category and subcategory: when provided, must match (and optional subcategory fallback to category-only).
     * - City, state, country are optional: when context has no location, only rows with no location match; when context has location, rows with no location OR matching location match (most specific wins).
     *
     * Resolution order: page-specific → dynamic (same or parent scope) → default.
     */
    public function getContentForContext(
        ?int $categoryId = null,
        ?int $subcategoryId = null,
        ?int $cityId = null,
        ?int $stateId = null,
        ?int $countryId = null
    ): ?Content {
        $query = Content::query()
            ->where('is_default', false)
            ->where(function ($q) use ($categoryId) {
                $q->whereNull('category_id')->orWhere('category_id', $categoryId);
            });

        // Subcategory page: include both this subcategory and category-only rows (so dynamic category content can apply)
        if ($subcategoryId !== null) {
            $query->where(function ($q) use ($subcategoryId) {
                $q->where('subcategory_id', $subcategoryId)->orWhereNull('subcategory_id');
            });
        } else {
            $query->whereNull('subcategory_id');
        }

         // Location is optional: if context has no location, only match rows with no location; if context has location, match rows with no location OR matching location (most specific wins later)
        $query
            ->where(function ($q) use ($cityId) {
                $cityId === null ? $q->whereNull('city_id') : $q->whereNull('city_id')->orWhere('city_id', $cityId);
            })
            ->where(function ($q) use ($stateId) {
                $stateId === null ? $q->whereNull('state_id') : $q->whereNull('state_id')->orWhere('state_id', $stateId);
            })
            ->where(function ($q) use ($countryId) {
                $countryId === null ? $q->whereNull('country_id') : $q->whereNull('country_id')->orWhere('country_id', $countryId);
            });

        $candidates = $query->get();

        // Rows with is_specific_to_page=true only match when context exactly matches their scope (null-safe compare)
        $candidates = $candidates->filter(function (Content $row) use ($categoryId, $subcategoryId, $cityId, $stateId, $countryId) {
            if (! $row->is_specific_to_page) {
                return true;
            }
            $same = static function ($a, $b): bool {
                $empty = static fn ($v) => $v === null || $v === '';
                if ($empty($a) && $empty($b)) {
                    return true;
                }
                if ($empty($a) || $empty($b)) {
                    return false;
                }
                return (int) $a === (int) $b;
            };
            return $same($row->category_id, $categoryId)
                && $same($row->subcategory_id, $subcategoryId)
                && $same($row->city_id, $cityId)
                && $same($row->state_id, $stateId)
                && $same($row->country_id, $countryId);
        });

        if ($candidates->isEmpty()) {
            return $this->ensureDefaultContentExists();
        }

        
        // Order by specificity: most non-null scope columns first
        $best = $candidates->sortByDesc(function (Content $row) {
            return (
                ($row->category_id !== null ? 1 : 0) +
                ($row->subcategory_id !== null ? 1 : 0) +
                ($row->city_id !== null ? 1 : 0) +
                ($row->state_id !== null ? 1 : 0) +
                ($row->country_id !== null ? 1 : 0)
            );
        })->first();

        return $best;
    }

    /**
     * Get resolved meta and content for a page, with wildcards replaced.
     *
     * Load order: page-specific content → dynamic content → default content.
     * Wildcards are replaced using the given context (category, subcategory, country, state, city).
     * When country is not in context, the default country is used for {country} and {app.country}.
     *
     * @param  array{category_id?: int, subcategory_id?: int, city_id?: int, state_id?: int, country_id?: int}  $context
     * @return array{title: string|null, description: string|null, keywords: string|null, content: string|null, tags: string|null}
     */
    public function getResolvedContent(array $context = []): array
    {
        $categoryId = $this->contextInt($context, 'category_id');
        $subcategoryId = $this->contextInt($context, 'subcategory_id');
        $cityId = $this->contextInt($context, 'city_id');
        $stateId = $this->contextInt($context, 'state_id');
        $countryId = $this->contextInt($context, 'country_id');

        return app(QueryCacheService::class)->remember(
            'content.resolved',
            [
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
                'city_id' => $cityId,
                'state_id' => $stateId,
                'country_id' => $countryId,
            ],
            null,
            fn (): array => $this->buildResolvedContent($categoryId, $subcategoryId, $cityId, $stateId, $countryId)
        );
    }

    /**
     * Build the resolved+wildcard-replaced payload. Cached by getResolvedContent().
     *
     * @return array{title: ?string, description: ?string, keywords: ?string, content: ?string, tags: ?string}
     */
    private function buildResolvedContent(
        ?int $categoryId,
        ?int $subcategoryId,
        ?int $cityId,
        ?int $stateId,
        ?int $countryId
    ): array {
        // If subcategory is provided but invalid (missing or not under this category), drop it.
        if ($subcategoryId !== null) {
            $sub = Category::find($subcategoryId);
            if (! $sub || (int) $sub->parent_id !== (int) $categoryId) {
                $subcategoryId = null;
            }
        }

        $content = $this->getContentForContext($categoryId, $subcategoryId, $cityId, $stateId, $countryId);
        if (! $content) {
            $content = $this->ensureDefaultContentExists();
        }

        $replacements = $this->buildReplacements($categoryId, $subcategoryId, $cityId, $stateId, $countryId);

        return [
            'title' => $this->normalizeReplacedText($this->replaceWildcards($content->title, $replacements)),
            'description' => $this->normalizeReplacedText($this->replaceWildcards($content->description, $replacements)),
            'keywords' => $this->normalizeReplacedText($this->replaceWildcards($content->keywords, $replacements)),
            'content' => $this->normalizeReplacedText($this->replaceWildcards($content->content, $replacements)),
            'tags' => $this->normalizeReplacedText($this->replaceWildcards($content->tags, $replacements)),
        ];
    }

    /**
     * Build replacement map for wildcards based on page context (category, subcategory, country, state, city).
     * When country is not in context, the default country (settings or first country) is used for {country} and {app.country}.
     *
     * @return array<string, string>
     */
    public function buildReplacements(
        ?int $categoryId = null,
        ?int $subcategoryId = null,
        ?int $cityId = null,
        ?int $stateId = null,
        ?int $countryId = null
    ): array {
        $appName = config('app.name');
        $replacements = [
            '{app.name}' => $appName,
            '{app.country}' => '',
            '{city}' => '',
            '{state}' => '',
            '{country}' => '',
            '{category}' => '',
            '{sub_categories}' => '',
        ];

        // Use default country for {country} and {app.country} when page has no country in context
        if ($countryId === null) {
            $defaultCountryId = SettingsHelper::get('country_id');
            if ($defaultCountryId !== null && $defaultCountryId !== '') {
                $countryId = (int) $defaultCountryId;
            } else {
                $firstCountry = Country::query()->orderBy('id')->first();
                $countryId = $firstCountry?->id;
            }
        }

        if ($countryId) {
            $country = Country::find($countryId);
            if ($country) {
                $replacements['{country}'] = $country->name;
                $replacements['{app.country}'] = $country->name;
            }
        }

        if ($stateId) {
            $state = State::find($stateId);
            if ($state) {
                $replacements['{state}'] = $state->name;
            }
        }

        if ($cityId) {
            $city = City::with('state', 'country')->find($cityId);
            if ($city) {
                $replacements['{city}'] = $city->name;
                if (! $replacements['{state}'] && $city->state) {
                    $replacements['{state}'] = $city->state->name;
                }
                if (! $replacements['{country}'] && $city->country) {
                    $replacements['{country}'] = $city->country->name;
                }
            }
        }

        if ($categoryId) {
            $category = Category::find($categoryId);
            if ($category) {
                $replacements['{category}'] = $category->name;
            }
        }

        if ($subcategoryId) {
            $sub = Category::find($subcategoryId);
            if ($sub) {
                $replacements['{sub_categories}'] = $sub->name;
            }
        }

        return $replacements;
    }

    /**
     * Replace wildcards in text.
     *
     * @param  string|null  $text
     * @param  array<string, string>  $replacements
     */
    public function replaceWildcards(?string $text, array $replacements): ?string
    {
        if ($text === null || $text === '') {
            return $text;
        }

        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }

    /**
     * Normalize text after wildcard replacement: trim and collapse multiple spaces/commas.
     */
    private function normalizeReplacedText(?string $text): ?string
    {
        if ($text === null || $text === '') {
            return $text;
        }

        $text = trim($text);
        $text = (string) preg_replace('/\s{2,}/', ' ', $text);
        $text = (string) preg_replace('/,\s*,/', ',', $text);

        return trim($text);
    }

    /**
     * Resolve a location slug (state, city, or city-area) to context ids for content resolution and wildcard replacement.
     *
     * @return array{city_id?: int, state_id?: int, country_id?: int}
     */
    public function getLocationContextFromSlug(string $locationSlug): array
    {
        $slug = trim($locationSlug);
        if ($slug === '') {
            return [];
        }

        $slugLower = strtolower($slug);

        $state = State::whereRaw('LOWER(slug) = ?', [$slugLower])->first();
        if ($state) {
            return [
                'state_id' => $state->id,
                'country_id' => $state->country_id,
            ];
        }

        $city = City::whereRaw('LOWER(slug) = ?', [$slugLower])->first();
        if ($city) {
            return [
                'city_id' => $city->id,
                'state_id' => $city->state_id,
                'country_id' => $city->country_id,
            ];
        }

        $area = CityArea::whereRaw('LOWER(slug) = ?', [$slugLower])->with('city')->first();
        if ($area && $area->city) {
            return [
                'city_id' => $area->city->id,
                'state_id' => $area->city->state_id,
                'country_id' => $area->city->country_id,
            ];
        }

        return [];
    }

    /**
     * Get context value as int for content resolution (preserves null when key missing or empty).
     */
    private function contextInt(array $context, string $key): ?int
    {
        if (! array_key_exists($key, $context) || $context[$key] === null || $context[$key] === '') {
            return null;
        }

        return (int) $context[$key];
    }

    /**
     * Ensure the global default content row exists (so every page can show content).
     */
    private function ensureDefaultContentExists(): Content
    {
        $content = Content::where('is_default', true)->first();

        $defaultTemplate = [
            'title' => 'Buy and sell ads {category} in {city} {state} {country} {app.name}',
            'description' => 'Find thousands of ads in {category} and {sub_categories} in {city}, {state}, {country}. {app.name}',
            'keywords' => '{category}, {sub_categories}, {city}, {state}, {country}, classifieds, {app.name}',
            'content' => '<p>Welcome to {app.name}. Buy and sell ads in {category} in {city} {state} {country}.</p>',
            'tags' => '{category}, {sub_categories}, {city}, {state}, {country}',
        ];

        if (! $content) {
            $content = Content::create(array_merge($defaultTemplate, [
                'category_id' => null,
                'subcategory_id' => null,
                'city_id' => null,
                'state_id' => null,
                'country_id' => null,
                'is_default' => true,
            ]));
        } else {
            // Update existing default so wildcards {state}, {city}, {country}, {app.name} are replaced
            $title = $content->title ?? '';
            $needsUpdate = ! str_contains($title, '{app.name}') || ! str_contains($title, '{state}');
            if ($needsUpdate) {
                $content->update($defaultTemplate);
            }
        }

        return $content;
    }
}
