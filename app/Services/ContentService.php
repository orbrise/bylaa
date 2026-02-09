<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Content;
use App\Models\City;
use App\Models\Country;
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
     * Resolve content for the given context. Returns the most specific matching row, then default.
     * A row "matches" when each of its non-null scope columns equals the context (e.g. content for category_id=5
     * matches when context category_id is 5). Most specific = most non-null scope columns.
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

        // On subcategory page: only use rows that have this subcategory (do not fall back to category-only content)
        if ($subcategoryId !== null) {
            $query->where('subcategory_id', $subcategoryId);
        } else {
            $query->whereNull('subcategory_id');
        }

        $query
            ->where(function ($q) use ($cityId) {
                $q->whereNull('city_id')->orWhere('city_id', $cityId);
            })
            ->where(function ($q) use ($stateId) {
                $q->whereNull('state_id')->orWhere('state_id', $stateId);
            })
            ->where(function ($q) use ($countryId) {
                $q->whereNull('country_id')->orWhere('country_id', $countryId);
            });

        $candidates = $query->get();

        if ($candidates->isEmpty()) {
            return Content::where('is_default', true)->first();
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
     * Get resolved meta and content with wildcards replaced.
     *
     * @param  array{category_id?: int, subcategory_id?: int, city_id?: int, state_id?: int, country_id?: int}  $context
     * @return array{title: string|null, description: string|null, keywords: string|null, content: string|null, tags: string|null}
     */
    public function getResolvedContent(array $context = []): array
    {
        $categoryId = $context['category_id'] ?? null;
        $subcategoryId = $context['subcategory_id'] ?? null;
        $cityId = $context['city_id'] ?? null;
        $stateId = $context['state_id'] ?? null;
        $countryId = $context['country_id'] ?? null;

        $content = $this->getContentForContext(
            $categoryId,
            $subcategoryId,
            $cityId,
            $stateId,
            $countryId
        );

        if (! $content) {
            return [
                'title' => null,
                'description' => null,
                'keywords' => null,
                'content' => null,
                'tags' => null,
            ];
        }

        $replacements = $this->buildReplacements(
            $categoryId,
            $subcategoryId,
            $cityId,
            $stateId,
            $countryId
        );

        return [
            'title' => $this->replaceWildcards($content->title, $replacements),
            'description' => $this->replaceWildcards($content->description, $replacements),
            'keywords' => $this->replaceWildcards($content->keywords, $replacements),
            'content' => $this->replaceWildcards($content->content, $replacements),
            'tags' => $this->replaceWildcards($content->tags, $replacements),
        ];
    }

    /**
     * Build replacement map for wildcards.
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
}
