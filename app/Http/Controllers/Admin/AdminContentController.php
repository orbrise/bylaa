<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\Content;
use App\Models\Country;
use App\Models\State;
use App\Services\ContentService;
use App\Services\AdminLocationService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminContentController extends Controller
{
    public function __construct(
        protected AdminLocationService $locationService
    ) {}

    /**
     * Show the default content (edit form). Optional search filters: category_id, subcategory_id,
     * city_id, state_id, country_id. When set, resolved content for that context is shown.
     */
    public function showDefault(Request $request): Response
    {
        $categoryId = $request->filled('category_id') ? (int) $request->category_id : null;
        $subcategoryId = $request->filled('subcategory_id') ? (int) $request->subcategory_id : null;
        $cityId = $request->filled('city_id') ? (int) $request->city_id : null;
        $stateId = $request->filled('state_id') ? (int) $request->state_id : null;
        $countryId = $request->filled('country_id') ? (int) $request->country_id : null;

        $contentService = app(ContentService::class);
        $content = $contentService->getContentForContext(
            $categoryId,
            $subcategoryId,
            $cityId,
            $stateId,
            $countryId
        );

        $defaultContent = $this->ensureDefaultContentExists();
        if (! $content) {
            $content = $defaultContent;
        }

        $categories = Category::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);
        $countries = $this->locationService->getCountriesForSelect();

        return Inertia::render('admin/Content/DefaultContent', [
            'content' => $content,
            'defaultContent' => $defaultContent,
            'wildcards' => ContentService::WILDCARDS,
            'categories' => $categories,
            'countries' => $countries,
            'searchFilters' => [
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
                'city_id' => $cityId,
                'state_id' => $stateId,
                'country_id' => $countryId,
            ],
        ]);
    }

    /**
     * Options for Sub Category dropdown (by category_id).
     */
    public function optionsSubcategories(Request $request)
    {
        $request->validate(['category_id' => ['required', 'exists:categories,id']]);
        $items = Category::where('parent_id', $request->category_id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json(['items' => $items]);
    }

    /**
     * Options for State dropdown (by country_id).
     */
    public function optionsStates(Request $request)
    {
        $request->validate(['country_id' => ['required', 'exists:countries,id']]);
        $country = Country::findOrFail($request->country_id);
        $items = $this->locationService->getStatesForSelect($country);

        return response()->json(['items' => $items]);
    }

    /**
     * Options for City dropdown (by country_id + state_id).
     */
    public function optionsCities(Request $request)
    {
        $request->validate([
            'country_id' => ['required', 'exists:countries,id'],
            'state_id' => ['required', 'exists:states,id'],
        ]);
        $country = Country::findOrFail($request->country_id);
        $state = State::findOrFail($request->state_id);
        $items = $this->locationService->getCitiesForSelect($country, $state);

        return response()->json(['items' => $items]);
    }

    /**
     * Create unique content for a selected scope (category, subcategory, city, state, country).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'tags' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'integer', 'exists:categories,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'state_id' => ['nullable', 'integer', 'exists:states,id'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
        ]);

        $content = Content::create([
            'title' => $validated['title'] ?? '',
            'description' => $validated['description'] ?? null,
            'keywords' => $validated['keywords'] ?? null,
            'content' => $validated['content'] ?? null,
            'tags' => $validated['tags'] ?? null,
            'category_id' => $validated['category_id'] ?? null,
            'subcategory_id' => $validated['subcategory_id'] ?? null,
            'city_id' => $validated['city_id'] ?? null,
            'state_id' => $validated['state_id'] ?? null,
            'country_id' => $validated['country_id'] ?? null,
            'is_default' => false,
        ]);

        $query = array_filter([
            'category_id' => $content->category_id,
            'subcategory_id' => $content->subcategory_id,
            'city_id' => $content->city_id,
            'state_id' => $content->state_id,
            'country_id' => $content->country_id,
        ], fn ($v) => $v !== null && $v !== '');

        return redirect()->route('admin.content.default', $query)
            ->with('success', 'Content created successfully.');
    }

    /**
     * Update the default content. Only meta columns are updated; scope IDs remain null for default.
     */
    public function updateDefault(Request $request)
    {
        $content = Content::where('is_default', true)->firstOrFail();

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'tags' => ['nullable', 'string'],
        ]);

        $content->update($validated);

        return redirect()->route('admin.content.default')
            ->with('success', 'Default content updated successfully.');
    }

    /**
     * Update or create content by scope. One row per (category_id, subcategory_id).
     *
     * - User selects category and updates → new row created (or existing updated) for that category.
     * - User adds subcategory and updates → new row created for that category + subcategory.
     * - When user adds city/state: if subcategory is linked we update that row's city_id/state_id;
     *   if only category is linked we update that row's city_id/state_id. No new row for location.
     * - Default content: scope empty → update default content in place.
     */
    public function updateOrCreateByScope(Request $request)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'tags' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'integer', 'exists:categories,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'state_id' => ['nullable', 'integer', 'exists:states,id'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'is_specific_to_page' => ['nullable', 'boolean'],
        ]);

        $categoryId = $validated['category_id'] ?? null;
        $subcategoryId = $validated['subcategory_id'] ?? null;
        $cityId = $validated['city_id'] ?? null;
        $stateId = $validated['state_id'] ?? null;
        $countryId = $validated['country_id'] ?? null;

        $hasScope = $categoryId !== null || $subcategoryId !== null || $cityId !== null
            || $stateId !== null || $countryId !== null;

        if (! $hasScope) {
            $content = Content::where('is_default', true)->firstOrFail();
            $content->update([
                'title' => $validated['title'] ?? $content->title,
                'description' => $validated['description'] ?? $content->description,
                'keywords' => $validated['keywords'] ?? $content->keywords,
                'content' => $validated['content'] ?? $content->content,
                'tags' => $validated['tags'] ?? $content->tags,
            ]);

            return redirect()->route('admin.content.default')
                ->with('success', 'Default content updated successfully.');
        }

        // Find existing row by full scope (category, subcategory, country, state, city) so state/city-only content is found
        $content = Content::where('is_default', false)
            ->where(function ($q) use ($categoryId) {
                $categoryId === null ? $q->whereNull('category_id') : $q->where('category_id', $categoryId);
            })
            ->where(function ($q) use ($subcategoryId) {
                $subcategoryId === null ? $q->whereNull('subcategory_id') : $q->where('subcategory_id', $subcategoryId);
            })
            ->where(function ($q) use ($countryId) {
                $countryId === null ? $q->whereNull('country_id') : $q->where('country_id', $countryId);
            })
            ->where(function ($q) use ($stateId) {
                $stateId === null ? $q->whereNull('state_id') : $q->where('state_id', $stateId);
            })
            ->where(function ($q) use ($cityId) {
                $cityId === null ? $q->whereNull('city_id') : $q->where('city_id', $cityId);
            })
            ->first();

        $isSpecificToPage = (bool) ($validated['is_specific_to_page'] ?? false);

        $meta = [
            'title' => $validated['title'] ?? '',
            'description' => $validated['description'] ?? null,
            'keywords' => $validated['keywords'] ?? null,
            'content' => $validated['content'] ?? null,
            'tags' => $validated['tags'] ?? null,
            'city_id' => $cityId,
            'state_id' => $stateId,
            'country_id' => $countryId,
            'is_specific_to_page' => $isSpecificToPage,
        ];

        if ($content) {
            $content->update($meta);
            $message = 'Content updated successfully.';
        } else {
            Content::create(array_merge($meta, [
                'category_id' => $categoryId,
                'subcategory_id' => $subcategoryId,
                'is_default' => false,
            ]));
            $message = 'Content created successfully for this selection.';
        }

        $query = array_filter([
            'category_id' => $categoryId,
            'subcategory_id' => $subcategoryId,
            'city_id' => $cityId,
            'state_id' => $stateId,
            'country_id' => $countryId,
        ], fn ($v) => $v !== null && $v !== '');

        return redirect()->route('admin.content.default', $query)
            ->with('success', $message);
    }

    /**
     * Update any content row by id (meta columns only). Used when editing an existing scope-specific row.
     */
    public function update(Request $request, Content $content)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'keywords' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'tags' => ['nullable', 'string'],
        ]);

        $content->update($validated);

        $filters = $request->only(['category_id', 'subcategory_id', 'city_id', 'state_id', 'country_id']);
        $query = array_filter($filters, fn ($v) => $v !== null && $v !== '');

        return redirect()->route('admin.content.default', $query)
            ->with('success', 'Content updated successfully.');
    }

    private function ensureDefaultContentExists(): Content
    {
        $content = Content::where('is_default', true)->first();

        if (! $content) {
            $content = Content::create([
                'title' => config('app.name') . ' - Buy and sell in {city} {state} {country}',
                'description' => 'Find thousands of ads in {category} and {sub_categories} in {city}, {state}, {country}.',
                'keywords' => '{category}, {sub_categories}, {city}, {state}, {country}, classifieds, ' . config('app.name'),
                'content' => '<p>Welcome to ' . config('app.name') . '. Find thousands of ads in {category} and {sub_categories} in {city} {state} {country}.</p>',
                'tags' => '{category}, {sub_categories}, {city}, {state}, {country}',
                'category_id' => null,
                'subcategory_id' => null,
                'city_id' => null,
                'state_id' => null,
                'country_id' => null,
                'is_default' => true,
            ]);
        }

        return $content;
    }
}
